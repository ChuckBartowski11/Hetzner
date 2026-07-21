<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Dns;

final readonly class Zone
{
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?int $ttl = null,
        public ?string $status = null,
        public array $ns = [],
        public ?int $recordsCount = null,
        public ?bool $paused = null,
        public ?bool $isSecondaryDns = null,
        public ?string $created = null,
        public ?string $modified = null,
        public ?string $verified = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_scalar($data['id']) ? (string) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['ttl']) && \is_numeric($data['ttl']) ? (int) $data['ttl'] : null,
            isset($data['status']) && \is_scalar($data['status']) ? (string) $data['status'] : null,
            \is_array($data['ns'] ?? null) ? $data['ns'] : [],
            isset($data['records_count']) && \is_numeric($data['records_count']) ? (int) $data['records_count'] : null,
            isset($data['paused']) ? (bool) $data['paused'] : null,
            isset($data['is_secondary_dns']) ? (bool) $data['is_secondary_dns'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            isset($data['modified']) && \is_scalar($data['modified']) ? (string) $data['modified'] : null,
            isset($data['verified']) && \is_scalar($data['verified']) ? (string) $data['verified'] : null,
            $data,
        );
    }
}
