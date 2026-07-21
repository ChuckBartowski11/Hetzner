<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Dns;

final readonly class Record
{
    public function __construct(
        public ?string $id = null,
        public ?string $zoneId = null,
        public ?string $type = null,
        public ?string $name = null,
        public ?string $value = null,
        public ?int $ttl = null,
        public ?string $created = null,
        public ?string $modified = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_scalar($data['id']) ? (string) $data['id'] : null,
            isset($data['zone_id']) && \is_scalar($data['zone_id']) ? (string) $data['zone_id'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['value']) && \is_scalar($data['value']) ? (string) $data['value'] : null,
            isset($data['ttl']) && \is_numeric($data['ttl']) ? (int) $data['ttl'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            isset($data['modified']) && \is_scalar($data['modified']) ? (string) $data['modified'] : null,
            $data,
        );
    }
}
