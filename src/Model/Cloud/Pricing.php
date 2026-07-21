<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Pricing
{
    public function __construct(
        public ?string $currency = null,
        public ?string $vatRate = null,
        public array $primaryIps = [],
        public array $floatingIps = [],
        public ?array $image = null,
        public ?array $volume = null,
        public ?array $serverBackup = null,
        public array $serverTypes = [],
        public array $loadBalancerTypes = [],
        public ?array $floatingIp = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['currency']) && \is_scalar($data['currency']) ? (string) $data['currency'] : null,
            isset($data['vat_rate']) && \is_scalar($data['vat_rate']) ? (string) $data['vat_rate'] : null,
            \is_array($data['primary_ips'] ?? null) ? $data['primary_ips'] : [],
            \is_array($data['floating_ips'] ?? null) ? $data['floating_ips'] : [],
            \is_array($data['image'] ?? null) ? $data['image'] : null,
            \is_array($data['volume'] ?? null) ? $data['volume'] : null,
            \is_array($data['server_backup'] ?? null) ? $data['server_backup'] : null,
            \is_array($data['server_types'] ?? null) ? $data['server_types'] : [],
            \is_array($data['load_balancer_types'] ?? null) ? $data['load_balancer_types'] : [],
            \is_array($data['floating_ip'] ?? null) ? $data['floating_ip'] : null,
            $data,
        );
    }
}
