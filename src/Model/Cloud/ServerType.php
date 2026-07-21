<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class ServerType
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?float $cores = null,
        public ?float $memory = null,
        public ?float $disk = null,
        public ?bool $deprecated = null,
        public array $prices = [],
        public ?string $storageType = null,
        public ?string $cpuType = null,
        public ?string $category = null,
        public ?string $architecture = null,
        public ?array $deprecation = null,
        public array $locations = [],
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['description']) && \is_scalar($data['description']) ? (string) $data['description'] : null,
            isset($data['cores']) && \is_numeric($data['cores']) ? (float) $data['cores'] : null,
            isset($data['memory']) && \is_numeric($data['memory']) ? (float) $data['memory'] : null,
            isset($data['disk']) && \is_numeric($data['disk']) ? (float) $data['disk'] : null,
            isset($data['deprecated']) ? (bool) $data['deprecated'] : null,
            \is_array($data['prices'] ?? null) ? $data['prices'] : [],
            isset($data['storage_type']) && \is_scalar($data['storage_type']) ? (string) $data['storage_type'] : null,
            isset($data['cpu_type']) && \is_scalar($data['cpu_type']) ? (string) $data['cpu_type'] : null,
            isset($data['category']) && \is_scalar($data['category']) ? (string) $data['category'] : null,
            isset($data['architecture']) && \is_scalar($data['architecture']) ? (string) $data['architecture'] : null,
            \is_array($data['deprecation'] ?? null) ? $data['deprecation'] : null,
            \is_array($data['locations'] ?? null) ? $data['locations'] : [],
            $data,
        );
    }
}
