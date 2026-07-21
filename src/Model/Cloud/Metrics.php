<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Metrics
{
    public function __construct(
        public ?string $start = null,
        public ?string $end = null,
        public ?float $step = null,
        public ?array $timeSeries = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['start']) && \is_scalar($data['start']) ? (string) $data['start'] : null,
            isset($data['end']) && \is_scalar($data['end']) ? (string) $data['end'] : null,
            isset($data['step']) && \is_numeric($data['step']) ? (float) $data['step'] : null,
            \is_array($data['time_series'] ?? null) ? $data['time_series'] : null,
            $data,
        );
    }
}
