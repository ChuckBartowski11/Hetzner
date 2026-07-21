<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Volume
{
    public function __construct(
        public ?int $id = null,
        public ?string $created = null,
        public ?string $name = null,
        public ?int $server = null,
        public ?array $location = null,
        public ?float $size = null,
        public ?string $linuxDevice = null,
        public ?array $protection = null,
        public ?array $labels = null,
        public ?string $status = null,
        public ?string $format = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['server']) && \is_numeric($data['server']) ? (int) $data['server'] : null,
            \is_array($data['location'] ?? null) ? $data['location'] : null,
            isset($data['size']) && \is_numeric($data['size']) ? (float) $data['size'] : null,
            isset($data['linux_device']) && \is_scalar($data['linux_device']) ? (string) $data['linux_device'] : null,
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['status']) && \is_scalar($data['status']) ? (string) $data['status'] : null,
            isset($data['format']) && \is_scalar($data['format']) ? (string) $data['format'] : null,
            $data,
        );
    }
}
