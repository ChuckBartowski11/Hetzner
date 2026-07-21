<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Client;

use ChuckBartowski\HetznerSdk\Exception\AuthenticationException;
use ChuckBartowski\HetznerSdk\Exception\TransportException;
use ChuckBartowski\HetznerSdk\Response\ApiResponse;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\RetryableHttpClient;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class CloudClient
{
    private const BASE_URL = 'https://api.hetzner.cloud/v1';

    private readonly HttpClientInterface $httpClient;

    public function __construct(
        #[\SensitiveParameter]
        private readonly string $token,
        private readonly float $timeout = 30.0,
        bool $retryFailed = false,
        int $maxRetries = 3,
        ?HttpClientInterface $httpClient = null,
    ) {
        $client = $httpClient ?? HttpClient::create();
        $this->httpClient = $retryFailed ? new RetryableHttpClient($client, null, $maxRetries) : $client;
    }

    public function get(string $path, array $query = []): ApiResponse
    {
        return $this->request('GET', $path, $query);
    }

    public function post(string $path, array $json = []): ApiResponse
    {
        return $this->request('POST', $path, [], $json);
    }

    public function put(string $path, array $json = []): ApiResponse
    {
        return $this->request('PUT', $path, [], $json);
    }

    public function delete(string $path, array $query = []): ApiResponse
    {
        return $this->request('DELETE', $path, $query);
    }

    public function paginate(string $path, array $query = [], ?string $itemsKey = null, int $perPage = 50): \Generator
    {
        $page = 1;

        while (true) {
            $response = $this->get($path, array_merge($query, [
                'page' => $page,
                'per_page' => $perPage,
            ]))->ensureSuccess();

            foreach ($response->items($itemsKey) as $item) {
                yield $item;
            }

            $next = $response->nextPage();

            if (null === $next) {
                return;
            }

            $page = $next;
        }
    }

    private function request(string $method, string $path, array $query = [], ?array $json = null): ApiResponse
    {
        if ('' === $this->token) {
            throw new AuthenticationException('Missing Hetzner Cloud API token');
        }

        $options = [
            'headers' => ['Authorization' => 'Bearer '.$this->token],
            'query' => $query,
            'timeout' => $this->timeout,
        ];

        if (null !== $json) {
            $options['json'] = $json;
        }

        try {
            $response = $this->httpClient->request($method, self::BASE_URL.$path, $options);
            $statusCode = $response->getStatusCode();

            if (401 === $statusCode) {
                throw new AuthenticationException(sprintf('Hetzner Cloud authentication failed (HTTP %d)', $statusCode));
            }

            $headers = $response->getHeaders(false);
            $content = $response->getContent(false);
        } catch (TransportExceptionInterface $e) {
            throw new TransportException($e->getMessage(), 0, $e);
        }

        return ApiResponse::fromCloud($statusCode, $this->decode($content), $headers);
    }

    private function decode(string $content): mixed
    {
        if ('' === $content) {
            return null;
        }

        try {
            return json_decode($content, true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new TransportException('Invalid JSON response from the Hetzner Cloud API', 0, $e);
        }
    }
}
