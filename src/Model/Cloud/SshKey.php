<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class SshKey
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $fingerprint = null,
        public ?string $publicKey = null,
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
            isset($data['fingerprint']) && \is_scalar($data['fingerprint']) ? (string) $data['fingerprint'] : null,
            isset($data['public_key']) && \is_scalar($data['public_key']) ? (string) $data['public_key'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            $data,
        );
    }
}
