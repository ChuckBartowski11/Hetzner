<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class PlacementGroup
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?array $labels = null,
        public ?string $type = null,
        public ?string $created = null,
        public array $servers = [],
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            \is_array($data['servers'] ?? null) ? $data['servers'] : [],
            $data,
        );
    }
}
