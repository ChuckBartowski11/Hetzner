<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Dns;

use ChuckBartowski\HetznerSdk\Client\DnsClient;
use ChuckBartowski\HetznerSdk\Response\ApiResponse;

abstract class AbstractDnsApi
{
    public function __construct(protected readonly DnsClient $client)
    {
    }

    protected function get(string $path, array $query = []): ApiResponse
    {
        return $this->client->get($path, $query)->ensureSuccess();
    }

    protected function post(string $path, array $json = [], ?string $rawBody = null): ApiResponse
    {
        return $this->client->post($path, $json, $rawBody)->ensureSuccess();
    }

    protected function put(string $path, array $json = []): ApiResponse
    {
        return $this->client->put($path, $json)->ensureSuccess();
    }

    protected function delete(string $path): ApiResponse
    {
        return $this->client->delete($path)->ensureSuccess();
    }
}
