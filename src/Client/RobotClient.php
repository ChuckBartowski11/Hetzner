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

final class RobotClient
{
    private const BASE_URL = 'https://robot-ws.your-server.de';

    private readonly HttpClientInterface $httpClient;

    public function __construct(
        private readonly string $username,
        #[\SensitiveParameter]
        private readonly string $password,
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

    public function post(string $path, array $body = []): ApiResponse
    {
        return $this->request('POST', $path, [], $body);
    }

    public function put(string $path, array $body = []): ApiResponse
    {
        return $this->request('PUT', $path, [], $body);
    }

    public function delete(string $path, array $body = []): ApiResponse
    {
        return $this->request('DELETE', $path, [], $body);
    }

    private function request(string $method, string $path, array $query = [], array $body = []): ApiResponse
    {
        if ('' === $this->username || '' === $this->password) {
            throw new AuthenticationException('Missing Hetzner Robot webservice credentials');
        }

        $options = [
            'auth_basic' => [$this->username, $this->password],
            'query' => $query,
            'timeout' => $this->timeout,
        ];

        if ([] !== $body) {
            $options['body'] = $body;
        }

        try {
            $response = $this->httpClient->request($method, self::BASE_URL.$path, $options);
            $statusCode = $response->getStatusCode();

            if (401 === $statusCode) {
                throw new AuthenticationException(sprintf('Hetzner Robot authentication failed (HTTP %d)', $statusCode));
            }

            $headers = $response->getHeaders(false);
            $content = $response->getContent(false);
        } catch (TransportExceptionInterface $e) {
            throw new TransportException($e->getMessage(), 0, $e);
        }

        return ApiResponse::fromRobot($statusCode, $this->decode($content), $headers);
    }

    private function decode(string $content): mixed
    {
        if ('' === $content) {
            return null;
        }

        try {
            return json_decode($content, true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new TransportException('Invalid JSON response from the Hetzner Robot webservice', 0, $e);
        }
    }
}
