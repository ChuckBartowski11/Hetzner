<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Response;

use ChuckBartowski\HetznerSdk\Exception\ApiException;
use ChuckBartowski\HetznerSdk\Exception\ConflictException;
use ChuckBartowski\HetznerSdk\Exception\RateLimitException;
use ChuckBartowski\HetznerSdk\Exception\ResourceLimitException;
use ChuckBartowski\HetznerSdk\Exception\ResourceNotFoundException;

final readonly class ApiResponse
{
    public function __construct(
        public bool $success,
        public int $statusCode,
        public mixed $data,
        public array $errors,
        public mixed $raw,
        public array $headers = [],
        public ?string $errorCode = null,
    ) {
    }

    public static function fromCloud(int $statusCode, mixed $payload, array $headers = []): self
    {
        $success = $statusCode >= 200 && $statusCode < 300;
        $errors = [];
        $code = null;

        if (!$success) {
            if (\is_array($payload) && \is_array($payload['error'] ?? null)) {
                $code = isset($payload['error']['code']) ? (string) $payload['error']['code'] : null;
                $message = (string) ($payload['error']['message'] ?? 'Unknown error');
                $errors = [null !== $code ? sprintf('%s: %s', $code, $message) : $message];
            } else {
                $errors = [sprintf('HTTP %d', $statusCode)];
            }
        }

        return new self($success, $statusCode, $payload, $errors, $payload, $headers, $code);
    }

    public static function fromRobot(int $statusCode, mixed $payload, array $headers = []): self
    {
        return self::fromCloud($statusCode, $payload, $headers);
    }

    public static function fromDns(int $statusCode, mixed $payload, array $headers = []): self
    {
        $success = $statusCode >= 200 && $statusCode < 300;
        $errors = [];
        $code = null;

        if (!$success) {
            if (\is_array($payload) && \is_array($payload['error'] ?? null)) {
                $code = isset($payload['error']['code']) ? (string) $payload['error']['code'] : null;
                $errors = [(string) ($payload['error']['message'] ?? sprintf('HTTP %d', $statusCode))];
            } elseif (\is_array($payload) && isset($payload['message'])) {
                $errors = [(string) $payload['message']];
            } else {
                $errors = [sprintf('HTTP %d', $statusCode)];
            }
        }

        return new self($success, $statusCode, $payload, $errors, $payload, $headers, $code);
    }

    public function ensureSuccess(): self
    {
        if ($this->success) {
            return $this;
        }

        $errors = $this->errors ?: ['Hetzner API call failed'];
        $retryAfter = $this->header('retry-after');

        throw match (true) {
            429 === $this->statusCode || 'rate_limit_exceeded' === $this->errorCode => new RateLimitException($errors, $this->statusCode, $this->raw, null !== $retryAfter ? (int) $retryAfter : null),
            404 === $this->statusCode || 'not_found' === $this->errorCode => new ResourceNotFoundException($errors, $this->statusCode, $this->raw),
            409 === $this->statusCode || \in_array($this->errorCode, ['conflict', 'uniqueness_error', 'locked'], true) => new ConflictException($errors, $this->statusCode, $this->raw),
            'resource_limit_exceeded' === $this->errorCode => new ResourceLimitException($errors, $this->statusCode, $this->raw),
            default => new ApiException($errors, $this->statusCode, $this->raw),
        };
    }

    public function data(?string $key = null, mixed $default = null): mixed
    {
        if (null === $key) {
            return $this->data;
        }

        return \is_array($this->data) ? ($this->data[$key] ?? $default) : $default;
    }

    public function items(?string $key = null): array
    {
        if (null !== $key) {
            $items = $this->data($key, []);

            return \is_array($items) ? $items : [];
        }

        if (!\is_array($this->data)) {
            return [];
        }

        if (array_is_list($this->data)) {
            return $this->data;
        }

        foreach ($this->data as $field => $value) {
            if ('meta' !== $field && \is_array($value) && array_is_list($value)) {
                return $value;
            }
        }

        return [];
    }

    public function first(?string $key = null): mixed
    {
        return $this->items($key)[0] ?? null;
    }

    public function totalCount(): ?int
    {
        $meta = $this->data('meta');

        if (\is_array($meta) && isset($meta['pagination']['total_entries'])) {
            return (int) $meta['pagination']['total_entries'];
        }

        return null;
    }

    public function nextPage(): ?int
    {
        $meta = $this->data('meta');

        if (\is_array($meta) && isset($meta['pagination']['next_page'])) {
            return null !== $meta['pagination']['next_page'] ? (int) $meta['pagination']['next_page'] : null;
        }

        return null;
    }

    public function action(): ?array
    {
        $action = $this->data('action');

        return \is_array($action) ? $action : null;
    }

    public function header(string $name): ?string
    {
        $values = $this->headers[strtolower($name)] ?? null;

        return \is_array($values) ? ($values[0] ?? null) : null;
    }

    public function as(string $model, ?string $key = null): ?object
    {
        $source = null !== $key ? $this->data($key) : $this->objectData();

        return \is_array($source) && !array_is_list($source) ? $model::from($source) : null;
    }

    public function asList(string $model, ?string $key = null): array
    {
        return array_map(
            static fn (array $item): object => $model::from($item),
            array_values(array_filter($this->items($key), 'is_array')),
        );
    }

    private function objectData(): ?array
    {
        if (!\is_array($this->data) || array_is_list($this->data)) {
            return null;
        }

        $withoutMeta = array_filter($this->data, static fn (string $k): bool => 'meta' !== $k, \ARRAY_FILTER_USE_KEY);

        if (1 === \count($withoutMeta)) {
            $only = $withoutMeta[array_key_first($withoutMeta)];

            if (\is_array($only) && !array_is_list($only)) {
                return $only;
            }
        }

        return $this->data;
    }
}
