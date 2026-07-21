<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Tests\Client;

use ChuckBartowski\HetznerSdk\Client\CloudClient;
use ChuckBartowski\HetznerSdk\Client\DnsClient;
use ChuckBartowski\HetznerSdk\Client\RobotClient;
use ChuckBartowski\HetznerSdk\Exception\ApiException;
use ChuckBartowski\HetznerSdk\Exception\AuthenticationException;
use ChuckBartowski\HetznerSdk\Exception\TransportException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpClient\Response\MockResponse;

final class ClientsTest extends TestCase
{
    public function testCloudSendsBearerToken(): void
    {
        $http = new MockHttpClient(function (string $method, string $url, array $options): JsonMockResponse {
            $this->assertSame('GET', $method);
            $this->assertSame('https://api.hetzner.cloud/v1/servers', $url);
            $this->assertContains('Authorization: Bearer CLOUDTOKEN', $options['headers']);

            return new JsonMockResponse(['servers' => [], 'meta' => ['pagination' => ['total_entries' => 0]]]);
        });

        $response = (new CloudClient('CLOUDTOKEN', httpClient: $http))->get('/servers');

        $this->assertTrue($response->success);
        $this->assertSame(0, $response->totalCount());
    }

    public function testCloudPaginateFollowsMetaNextPage(): void
    {
        $pages = [
            new JsonMockResponse(['servers' => [['id' => 1], ['id' => 2]], 'meta' => ['pagination' => ['next_page' => 2, 'total_entries' => 3]]]),
            new JsonMockResponse(['servers' => [['id' => 3]], 'meta' => ['pagination' => ['next_page' => null, 'total_entries' => 3]]]),
        ];
        $http = new MockHttpClient(function () use (&$pages): JsonMockResponse {
            return array_shift($pages);
        });

        $ids = [];

        foreach ((new CloudClient('T', httpClient: $http))->paginate('/servers', [], 'servers', 2) as $server) {
            $ids[] = $server['id'];
        }

        $this->assertSame([1, 2, 3], $ids);
    }

    public function testRobotSendsBasicAuthAndFormBody(): void
    {
        $http = new MockHttpClient(function (string $method, string $url, array $options): JsonMockResponse {
            $this->assertSame('POST', $method);
            $this->assertSame('https://robot-ws.your-server.de/reset/321', $url);
            $this->assertContains('Authorization: Basic '.base64_encode('robotuser:robotpass'), $options['headers']);
            $this->assertStringContainsString('type=hw', $options['body']);

            return new JsonMockResponse(['reset' => ['type' => 'hw']]);
        });

        $response = (new RobotClient('robotuser', 'robotpass', httpClient: $http))->post('/reset/321', ['type' => 'hw']);

        $this->assertTrue($response->success);
    }

    public function testDnsSendsAuthApiTokenHeader(): void
    {
        $http = new MockHttpClient(function (string $method, string $url, array $options): JsonMockResponse {
            $this->assertSame('https://dns.hetzner.com/api/v1/zones', $url);
            $this->assertContains('Auth-API-Token: DNSTOKEN', $options['headers']);

            return new JsonMockResponse(['zones' => []]);
        });

        $this->assertTrue((new DnsClient('DNSTOKEN', httpClient: $http))->get('/zones')->success);
    }

    public function testMissingCredentialsThrowBeforeAnyRequest(): void
    {
        $this->expectException(AuthenticationException::class);
        (new CloudClient('', httpClient: new MockHttpClient()))->get('/servers');
    }

    public function testCloudErrorMapsCodeAndMessage(): void
    {
        $http = new MockHttpClient(new JsonMockResponse([
            'error' => ['code' => 'invalid_input', 'message' => 'name is invalid'],
        ], ['http_code' => 422]));

        $response = (new CloudClient('T', httpClient: $http))->post('/servers', ['name' => '!']);

        $this->assertFalse($response->success);
        $this->assertSame(['invalid_input: name is invalid'], $response->errors);

        $this->expectException(ApiException::class);
        $response->ensureSuccess();
    }

    public function testInvalidJsonThrowsTransportException(): void
    {
        $http = new MockHttpClient(new MockResponse('<html></html>', ['http_code' => 200]));

        $this->expectException(TransportException::class);
        (new CloudClient('T', httpClient: $http))->get('/servers');
    }

    public function testRetryFailedRecoversFromTransientErrors(): void
    {
        $calls = 0;
        $http = new MockHttpClient(function () use (&$calls): JsonMockResponse {
            ++$calls;

            return 1 === $calls
                ? new JsonMockResponse(['error' => ['code' => 'unavailable', 'message' => 'try later']], ['http_code' => 503])
                : new JsonMockResponse(['servers' => []]);
        });

        $response = (new CloudClient('T', retryFailed: true, maxRetries: 2, httpClient: $http))->get('/servers');

        $this->assertTrue($response->success);
        $this->assertSame(2, $calls);
    }
}
