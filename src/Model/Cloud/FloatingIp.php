<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class FloatingIp
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $ip = null,
        public ?string $type = null,
        public ?int $server = null,
        public array $dnsPtr = [],
        public ?array $homeLocation = null,
        public ?bool $blocked = null,
        public ?array $protection = null,
        public ?array $labels = null,
        public ?string $created = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['description']) && \is_scalar($data['description']) ? (string) $data['description'] : null,
            isset($data['ip']) && \is_scalar($data['ip']) ? (string) $data['ip'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            isset($data['server']) && \is_numeric($data['server']) ? (int) $data['server'] : null,
            \is_array($data['dns_ptr'] ?? null) ? $data['dns_ptr'] : [],
            \is_array($data['home_location'] ?? null) ? $data['home_location'] : null,
            isset($data['blocked']) ? (bool) $data['blocked'] : null,
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            $data,
        );
    }
}
