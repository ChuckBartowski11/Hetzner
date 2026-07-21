<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Robot;

final readonly class DedicatedServer
{
    public function __construct(
        public ?int $serverNumber = null,
        public ?string $serverName = null,
        public ?string $serverIp = null,
        public ?string $serverIpv6Net = null,
        public ?string $product = null,
        public ?string $dc = null,
        public ?string $status = null,
        public ?bool $cancelled = null,
        public ?string $paidUntil = null,
        public array $ip = [],
        public array $subnet = [],
        public ?int $traffic = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        $server = \is_array($data['server'] ?? null) ? $data['server'] : $data;

        return new self(
            isset($server['server_number']) && \is_numeric($server['server_number']) ? (int) $server['server_number'] : null,
            isset($server['server_name']) && \is_scalar($server['server_name']) ? (string) $server['server_name'] : null,
            isset($server['server_ip']) && \is_scalar($server['server_ip']) ? (string) $server['server_ip'] : null,
            isset($server['server_ipv6_net']) && \is_scalar($server['server_ipv6_net']) ? (string) $server['server_ipv6_net'] : null,
            isset($server['product']) && \is_scalar($server['product']) ? (string) $server['product'] : null,
            isset($server['dc']) && \is_scalar($server['dc']) ? (string) $server['dc'] : null,
            isset($server['status']) && \is_scalar($server['status']) ? (string) $server['status'] : null,
            isset($server['cancelled']) ? (bool) $server['cancelled'] : null,
            isset($server['paid_until']) && \is_scalar($server['paid_until']) ? (string) $server['paid_until'] : null,
            \is_array($server['ip'] ?? null) ? $server['ip'] : [],
            \is_array($server['subnet'] ?? null) ? $server['subnet'] : [],
            isset($server['traffic']) && \is_numeric($server['traffic']) ? (int) $server['traffic'] : null,
            $server,
        );
    }
}
