<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Rrset
{
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?string $type = null,
        public ?int $ttl = null,
        public ?array $labels = null,
        public ?array $protection = null,
        public array $records = [],
        public ?int $zone = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_scalar($data['id']) ? (string) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            isset($data['ttl']) && \is_numeric($data['ttl']) ? (int) $data['ttl'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            \is_array($data['records'] ?? null) ? $data['records'] : [],
            isset($data['zone']) && \is_numeric($data['zone']) ? (int) $data['zone'] : null,
            $data,
        );
    }
}
