<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Network
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $ipRange = null,
        public array $subnets = [],
        public array $routes = [],
        public array $servers = [],
        public array $loadBalancers = [],
        public ?array $protection = null,
        public ?array $labels = null,
        public ?string $created = null,
        public ?bool $exposeRoutesToVswitch = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['ip_range']) && \is_scalar($data['ip_range']) ? (string) $data['ip_range'] : null,
            \is_array($data['subnets'] ?? null) ? $data['subnets'] : [],
            \is_array($data['routes'] ?? null) ? $data['routes'] : [],
            \is_array($data['servers'] ?? null) ? $data['servers'] : [],
            \is_array($data['load_balancers'] ?? null) ? $data['load_balancers'] : [],
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            isset($data['expose_routes_to_vswitch']) ? (bool) $data['expose_routes_to_vswitch'] : null,
            $data,
        );
    }
}
