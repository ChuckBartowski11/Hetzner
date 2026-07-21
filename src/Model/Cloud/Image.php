<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Image
{
    public function __construct(
        public ?int $id = null,
        public ?string $type = null,
        public ?string $status = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?float $imageSize = null,
        public ?float $diskSize = null,
        public ?string $created = null,
        public ?array $createdFrom = null,
        public ?int $boundTo = null,
        public ?string $osFlavor = null,
        public ?string $osVersion = null,
        public ?bool $rapidDeploy = null,
        public ?array $protection = null,
        public ?string $deprecated = null,
        public ?string $deleted = null,
        public ?array $labels = null,
        public ?string $architecture = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            isset($data['status']) && \is_scalar($data['status']) ? (string) $data['status'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['description']) && \is_scalar($data['description']) ? (string) $data['description'] : null,
            isset($data['image_size']) && \is_numeric($data['image_size']) ? (float) $data['image_size'] : null,
            isset($data['disk_size']) && \is_numeric($data['disk_size']) ? (float) $data['disk_size'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            \is_array($data['created_from'] ?? null) ? $data['created_from'] : null,
            isset($data['bound_to']) && \is_numeric($data['bound_to']) ? (int) $data['bound_to'] : null,
            isset($data['os_flavor']) && \is_scalar($data['os_flavor']) ? (string) $data['os_flavor'] : null,
            isset($data['os_version']) && \is_scalar($data['os_version']) ? (string) $data['os_version'] : null,
            isset($data['rapid_deploy']) ? (bool) $data['rapid_deploy'] : null,
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            isset($data['deprecated']) && \is_scalar($data['deprecated']) ? (string) $data['deprecated'] : null,
            isset($data['deleted']) && \is_scalar($data['deleted']) ? (string) $data['deleted'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['architecture']) && \is_scalar($data['architecture']) ? (string) $data['architecture'] : null,
            $data,
        );
    }
}
