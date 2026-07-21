<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Firewall
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?array $labels = null,
        public ?string $created = null,
        public array $rules = [],
        public array $appliedTo = [],
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            \is_array($data['rules'] ?? null) ? $data['rules'] : [],
            \is_array($data['applied_to'] ?? null) ? $data['applied_to'] : [],
            $data,
        );
    }
}
