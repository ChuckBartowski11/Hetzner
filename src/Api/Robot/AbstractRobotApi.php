<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Client\RobotClient;
use ChuckBartowski\HetznerSdk\Response\ApiResponse;

abstract class AbstractRobotApi
{
    public function __construct(protected readonly RobotClient $client)
    {
    }

    protected function get(string $path, array $query = []): ApiResponse
    {
        return $this->client->get($path, $query)->ensureSuccess();
    }

    protected function post(string $path, array $body = []): ApiResponse
    {
        return $this->client->post($path, $body)->ensureSuccess();
    }

    protected function put(string $path, array $body = []): ApiResponse
    {
        return $this->client->put($path, $body)->ensureSuccess();
    }

    protected function delete(string $path, array $body = []): ApiResponse
    {
        return $this->client->delete($path, $body)->ensureSuccess();
    }
}
