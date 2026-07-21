<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class PrimaryIp
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?array $labels = null,
        public ?string $created = null,
        public ?bool $blocked = null,
        public ?array $location = null,
        public ?string $ip = null,
        public array $dnsPtr = [],
        public ?array $protection = null,
        public ?string $type = null,
        public ?bool $autoDelete = null,
        public ?string $assigneeType = null,
        public ?int $assigneeId = null,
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
            isset($data['blocked']) ? (bool) $data['blocked'] : null,
            \is_array($data['location'] ?? null) ? $data['location'] : null,
            isset($data['ip']) && \is_scalar($data['ip']) ? (string) $data['ip'] : null,
            \is_array($data['dns_ptr'] ?? null) ? $data['dns_ptr'] : [],
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            isset($data['type']) && \is_scalar($data['type']) ? (string) $data['type'] : null,
            isset($data['auto_delete']) ? (bool) $data['auto_delete'] : null,
            isset($data['assignee_type']) && \is_scalar($data['assignee_type']) ? (string) $data['assignee_type'] : null,
            isset($data['assignee_id']) && \is_numeric($data['assignee_id']) ? (int) $data['assignee_id'] : null,
            $data,
        );
    }
}
