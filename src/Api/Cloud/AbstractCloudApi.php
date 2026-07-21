<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Client\CloudClient;
use ChuckBartowski\HetznerSdk\Exception\ApiException;
use ChuckBartowski\HetznerSdk\Response\ApiResponse;

abstract class AbstractCloudApi
{
    public function __construct(protected readonly CloudClient $client)
    {
    }

    protected function get(string $path, array $query = []): ApiResponse
    {
        return $this->client->get($path, $query)->ensureSuccess();
    }

    protected function post(string $path, array $json = []): ApiResponse
    {
        return $this->client->post($path, $json)->ensureSuccess();
    }

    protected function put(string $path, array $json = []): ApiResponse
    {
        return $this->client->put($path, $json)->ensureSuccess();
    }

    protected function delete(string $path, array $query = []): ApiResponse
    {
        return $this->client->delete($path, $query)->ensureSuccess();
    }

    protected function waitUntil(callable $fetch, callable $state, array $success, array $failure, float $timeout, float $interval, string $subject): ApiResponse
    {
        $deadline = microtime(true) + $timeout;

        while (true) {
            $response = $fetch();
            $current = $state($response);

            if (\in_array($current, $success, true)) {
                return $response;
            }

            if (\in_array($current, $failure, true)) {
                throw new ApiException(
                    [sprintf('%s entered state "%s" while waiting', $subject, (string) $current)],
                    $response->statusCode,
                    $response->raw,
                );
            }

            if (microtime(true) >= $deadline) {
                throw new ApiException(
                    [sprintf('Timed out after %.0f seconds waiting for %s (last state: "%s")', $timeout, $subject, (string) $current)],
                );
            }

            usleep((int) ($interval * 1_000_000));
        }
    }
}
