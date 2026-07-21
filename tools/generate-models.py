#!/usr/bin/env python3
import json
import re
import sys
from pathlib import Path

SKIP_KEYS = {"meta", "error", "root_password", "wss_url", "password", "action", "actions"}

SINGULAR = {
    "servers": "server",
    "images": "image",
    "volumes": "volume",
    "networks": "network",
    "firewalls": "firewall",
    "floating_ips": "floating_ip",
    "primary_ips": "primary_ip",
    "load_balancers": "load_balancer",
    "certificates": "certificate",
    "placement_groups": "placement_group",
    "ssh_keys": "ssh_key",
    "isos": "iso",
    "datacenters": "datacenter",
    "locations": "location",
    "server_types": "server_type",
    "load_balancer_types": "load_balancer_type",
}


def pascal(value: str) -> str:
    return "".join(part[:1].upper() + part[1:] for part in re.split(r"[_\-]", value) if part)


def camel(value: str) -> str:
    parts = re.split(r"[_\-]", value)
    return parts[0] + "".join(p[:1].upper() + p[1:] for p in parts[1:] if p)


def php_prop(name: str, spec: dict) -> tuple[str, str]:
    prop = camel(name)
    if prop == "raw":
        prop += "Value"
    ptype = spec.get("type")
    if isinstance(ptype, list):
        ptype = next((t for t in ptype if t != "null"), None)
    if ptype == "string":
        decl = f"public ?string ${prop} = null,"
        hydrate = f"isset($data['{name}']) && \\is_scalar($data['{name}']) ? (string) $data['{name}'] : null,"
    elif ptype == "integer":
        decl = f"public ?int ${prop} = null,"
        hydrate = f"isset($data['{name}']) && \\is_numeric($data['{name}']) ? (int) $data['{name}'] : null,"
    elif ptype == "number":
        decl = f"public ?float ${prop} = null,"
        hydrate = f"isset($data['{name}']) && \\is_numeric($data['{name}']) ? (float) $data['{name}'] : null,"
    elif ptype == "boolean":
        decl = f"public ?bool ${prop} = null,"
        hydrate = f"isset($data['{name}']) ? (bool) $data['{name}'] : null,"
    elif ptype == "array":
        decl = f"public array ${prop} = [],"
        hydrate = f"\\is_array($data['{name}'] ?? null) ? $data['{name}'] : [],"
    elif ptype == "object":
        decl = f"public ?array ${prop} = null,"
        hydrate = f"\\is_array($data['{name}'] ?? null) ? $data['{name}'] : null,"
    else:
        decl = f"public mixed ${prop} = null,"
        hydrate = f"$data['{name}'] ?? null,"
    return decl, hydrate


def is_object_schema(schema: dict) -> bool:
    stype = schema.get("type")
    if isinstance(stype, list):
        stype = next((t for t in stype if t != "null"), None)
    return (stype in (None, "object")) and isinstance(schema.get("properties"), dict) and len(schema["properties"]) > 2


def harvest(paths: dict) -> dict[str, dict]:
    resources: dict[str, dict] = {}
    for path_item in paths.values():
        for op in path_item.values():
            if not isinstance(op, dict):
                continue
            for status, resp in (op.get("responses") or {}).items():
                if not str(status).startswith("2"):
                    continue
                schema = (((resp or {}).get("content") or {}).get("application/json") or {}).get("schema") or {}
                for key, prop_schema in (schema.get("properties") or {}).items():
                    if key in SKIP_KEYS:
                        continue
                    if prop_schema.get("type") == "array" and is_object_schema(prop_schema.get("items", {})):
                        name = SINGULAR.get(key, key.rstrip("s"))
                        target = prop_schema["items"]
                    elif is_object_schema(prop_schema):
                        name = key
                        target = prop_schema
                    else:
                        continue
                    merged = resources.setdefault(name, {})
                    for pname, pspec in target["properties"].items():
                        merged.setdefault(pname, pspec)
    return resources


def render(class_name: str, props: dict) -> str:
    decls, hydrates, seen = [], [], set()
    for name, spec in props.items():
        if not isinstance(spec, dict):
            continue
        decl, hydrate = php_prop(name, spec)
        prop_name = decl.split("$")[1].split(" ")[0].rstrip(",")
        if prop_name in seen:
            continue
        seen.add(prop_name)
        decls.append("        " + decl)
        hydrates.append("            " + hydrate)
    decls.append("        public array $raw = [],")
    hydrates.append("            $data,")
    body = "\n".join(decls)
    hydration = "\n".join(hydrates)
    return f"""<?php

declare(strict_types=1);

namespace ChuckBartowski\\HetznerSdk\\Model\\Cloud;

final readonly class {class_name}
{{
    public function __construct(
{body}
    ) {{
    }}

    public static function from(array $data): self
    {{
        return new self(
{hydration}
        );
    }}
}}
"""


def main() -> None:
    spec = json.load(open(sys.argv[1]))
    out_dir = Path(sys.argv[2]) if len(sys.argv) > 2 else Path(__file__).resolve().parent.parent / "src" / "Model" / "Cloud"
    out_dir.mkdir(parents=True, exist_ok=True)
    resources = harvest(spec.get("paths", {}))
    count = 0
    for name, props in sorted(resources.items()):
        class_name = pascal(name)
        if not re.match(r"^[A-Z][A-Za-z0-9]*$", class_name):
            continue
        (out_dir / f"{class_name}.php").write_text(render(class_name, props))
        count += 1
    print(f"generated={count}: {', '.join(sorted(pascal(n) for n in resources))}")


if __name__ == "__main__":
    main()
