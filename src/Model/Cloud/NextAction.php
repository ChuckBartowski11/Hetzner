<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class NextAction
{
    public function __construct(
        public ?int $id = null,
        public ?string $command = null,
        public ?string $status = null,
        public ?string $started = null,
        public ?string $finished = null,
        public ?int $progress = null,
        public array $resources = [],
        public ?array $error = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['command']) && \is_scalar($data['command']) ? (string) $data['command'] : null,
            isset($data['status']) && \is_scalar($data['status']) ? (string) $data['status'] : null,
            isset($data['started']) && \is_scalar($data['started']) ? (string) $data['started'] : null,
            isset($data['finished']) && \is_scalar($data['finished']) ? (string) $data['finished'] : null,
            isset($data['progress']) && \is_numeric($data['progress']) ? (int) $data['progress'] : null,
            \is_array($data['resources'] ?? null) ? $data['resources'] : [],
            \is_array($data['error'] ?? null) ? $data['error'] : null,
            $data,
        );
    }
}
