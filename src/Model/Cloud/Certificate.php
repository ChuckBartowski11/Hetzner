<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Certificate
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?array $labels = null,
        public ?string $type = null,
        public ?string $certificate = null,
        public ?string $created = null,
        public ?string $notValidBefore = null,
        public ?string $notValidAfter = null,
        public array $domainNames = [],
        public ?string $fingerprint = null,
        public ?array $status = null,
        public array $usedBy = [],
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            isset($data['certificate']) && \is_scalar($data['certificate']) ? (string) $data['certificate'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            isset($data['not_valid_before']) && \is_scalar($data['not_valid_before']) ? (string) $data['not_valid_before'] : null,
            isset($data['not_valid_after']) && \is_scalar($data['not_valid_after']) ? (string) $data['not_valid_after'] : null,
            \is_array($data['domain_names'] ?? null) ? $data['domain_names'] : [],
            isset($data['fingerprint']) && \is_scalar($data['fingerprint']) ? (string) $data['fingerprint'] : null,
            \is_array($data['status'] ?? null) ? $data['status'] : null,
            \is_array($data['used_by'] ?? null) ? $data['used_by'] : [],
            $data,
        );
    }
}
