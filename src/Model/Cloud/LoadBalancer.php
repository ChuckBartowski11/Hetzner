<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class LoadBalancer
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?array $publicNet = null,
        public array $privateNet = [],
        public ?array $location = null,
        public ?array $loadBalancerType = null,
        public ?array $protection = null,
        public ?array $labels = null,
        public ?string $created = null,
        public array $services = [],
        public array $targets = [],
        public ?array $algorithm = null,
        public ?int $outgoingTraffic = null,
        public ?int $ingoingTraffic = null,
        public ?int $includedTraffic = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            \is_array($data['public_net'] ?? null) ? $data['public_net'] : null,
            \is_array($data['private_net'] ?? null) ? $data['private_net'] : [],
            \is_array($data['location'] ?? null) ? $data['location'] : null,
            \is_array($data['load_balancer_type'] ?? null) ? $data['load_balancer_type'] : null,
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            \is_array($data['services'] ?? null) ? $data['services'] : [],
            \is_array($data['targets'] ?? null) ? $data['targets'] : [],
            \is_array($data['algorithm'] ?? null) ? $data['algorithm'] : null,
            isset($data['outgoing_traffic']) && \is_numeric($data['outgoing_traffic']) ? (int) $data['outgoing_traffic'] : null,
            isset($data['ingoing_traffic']) && \is_numeric($data['ingoing_traffic']) ? (int) $data['ingoing_traffic'] : null,
            isset($data['included_traffic']) && \is_numeric($data['included_traffic']) ? (int) $data['included_traffic'] : null,
            $data,
        );
    }
}
