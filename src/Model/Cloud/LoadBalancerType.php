<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class LoadBalancerType
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?int $maxConnections = null,
        public ?int $maxServices = null,
        public ?int $maxTargets = null,
        public ?int $maxAssignedCertificates = null,
        public ?string $deprecated = null,
        public ?array $deprecation = null,
        public array $prices = [],
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['description']) && \is_scalar($data['description']) ? (string) $data['description'] : null,
            isset($data['max_connections']) && \is_numeric($data['max_connections']) ? (int) $data['max_connections'] : null,
            isset($data['max_services']) && \is_numeric($data['max_services']) ? (int) $data['max_services'] : null,
            isset($data['max_targets']) && \is_numeric($data['max_targets']) ? (int) $data['max_targets'] : null,
            isset($data['max_assigned_certificates']) && \is_numeric($data['max_assigned_certificates']) ? (int) $data['max_assigned_certificates'] : null,
            isset($data['deprecated']) && \is_scalar($data['deprecated']) ? (string) $data['deprecated'] : null,
            \is_array($data['deprecation'] ?? null) ? $data['deprecation'] : null,
            \is_array($data['prices'] ?? null) ? $data['prices'] : [],
            $data,
        );
    }
}
