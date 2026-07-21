<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Exception\ApiException;
use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class ActionApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/actions', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/actions/'.$id);
    }

    public function waitFor(int|array|ApiResponse $action, float $timeout = 300.0, float $interval = 1.0): ApiResponse
    {
        $id = match (true) {
            $action instanceof ApiResponse => (int) ($action->action()['id'] ?? 0),
            \is_array($action) => (int) ($action['id'] ?? 0),
            default => $action,
        };

        if (0 === $id) {
            throw new ApiException(['No action id found to wait for']);
        }

        $deadline = microtime(true) + $timeout;

        while (true) {
            $response = $this->find($id);
            $status = $response->data('action')['status'] ?? null;

            if ('success' === $status) {
                return $response;
            }

            if ('error' === $status) {
                $error = $response->data('action')['error'] ?? [];

                throw new ApiException(
                    [sprintf('Action %d failed: %s', $id, (string) ($error['message'] ?? 'unknown error'))],
                    $response->statusCode,
                    $response->raw,
                );
            }

            if (microtime(true) >= $deadline) {
                throw new ApiException([sprintf('Timed out after %.0f seconds waiting for action %d', $timeout, $id)]);
            }

            usleep((int) ($interval * 1_000_000));
        }
    }
}
