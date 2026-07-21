<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Iso
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $type = null,
        public ?array $deprecation = null,
        public ?string $architecture = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['description']) && \is_scalar($data['description']) ? (string) $data['description'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            \is_array($data['deprecation'] ?? null) ? $data['deprecation'] : null,
            isset($data['architecture']) && \is_scalar($data['architecture']) ? (string) $data['architecture'] : null,
            $data,
        );
    }
}
