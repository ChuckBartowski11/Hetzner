<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Tests\Api;

use ChuckBartowski\HetznerSdk\Client\CloudClient;
use ChuckBartowski\HetznerSdk\Exception\ApiException;
use ChuckBartowski\HetznerSdk\Exception\ConflictException;
use ChuckBartowski\HetznerSdk\Exception\RateLimitException;
use ChuckBartowski\HetznerSdk\Exception\ResourceLimitException;
use ChuckBartowski\HetznerSdk\Exception\ResourceNotFoundException;
use ChuckBartowski\HetznerSdk\HetznerCloud;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

final class RobustnessTest extends TestCase
{
    private function cloud(MockHttpClient $http): HetznerCloud
    {
        return new HetznerCloud(new CloudClient('T', httpClient: $http));
    }

    public function testNotFoundCodeThrowsResourceNotFoundException(): void
    {
        $http = new MockHttpClient(new JsonMockResponse([
            'error' => ['code' => 'not_found', 'message' => 'server not found'],
        ], ['http_code' => 404]));

        $this->expectException(ResourceNotFoundException::class);
        $this->cloud($http)->servers()->find(42);
    }

    public function testLockedCodeThrowsConflictException(): void
    {
        $http = new MockHttpClient(new JsonMockResponse([
            'error' => ['code' => 'locked', 'message' => 'resource is locked'],
        ], ['http_code' => 423]));

        $this->expectException(ConflictException::class);
        $this->cloud($http)->servers()->powerOn(42);
    }

    public function testRateLimitExposesRetryAfter(): void
    {
        $http = new MockHttpClient(new JsonMockResponse(
            ['error' => ['code' => 'rate_limit_exceeded', 'message' => 'slow down']],
            ['http_code' => 429, 'response_headers' => ['retry-after' => '42']],
        ));

        try {
            $this->cloud($http)->servers()->list();
            $this->fail('Expected RateLimitException');
        } catch (RateLimitException $e) {
            $this->assertSame(42, $e->getRetryAfter());
        }
    }

    public function testResourceLimitCodeThrowsDedicatedException(): void
    {
        $http = new MockHttpClient(new JsonMockResponse([
            'error' => ['code' => 'resource_limit_exceeded', 'message' => 'server limit reached'],
        ], ['http_code' => 403]));

        $this->expectException(ResourceLimitException::class);
        $this->cloud($http)->servers()->create('web01', 'cx22', 'ubuntu-24.04');
    }

    public function testWaitForActionPollsUntilSuccess(): void
    {
        $responses = [
            new JsonMockResponse(['action' => ['id' => 7, 'status' => 'running', 'progress' => 50]]),
            new JsonMockResponse(['action' => ['id' => 7, 'status' => 'success', 'progress' => 100]]),
        ];
        $http = new MockHttpClient($responses);

        $response = $this->cloud($http)->actions()->waitFor(7, 5.0, 0.0);

        $this->assertSame('success', $response->data('action')['status']);
    }

    public function testWaitForActionFailsOnErrorStatus(): void
    {
        $http = new MockHttpClient(new JsonMockResponse([
            'action' => ['id' => 7, 'status' => 'error', 'error' => ['code' => 'server_error', 'message' => 'disk exploded']],
        ]));

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('disk exploded');
        $this->cloud($http)->actions()->waitFor(7, 5.0, 0.0);
    }

    public function testWaitForActionAcceptsActionResponse(): void
    {
        $responses = [
            new JsonMockResponse(['action' => ['id' => 9, 'status' => 'running'], 'server' => ['id' => 1]]),
            new JsonMockResponse(['action' => ['id' => 9, 'status' => 'success']]),
        ];
        $http = new MockHttpClient($responses);

        $cloud = $this->cloud($http);
        $creation = $cloud->servers()->powerOn(1);

        $this->assertSame('success', $cloud->actions()->waitFor($creation, 5.0, 0.0)->data('action')['status']);
    }

    public function testWaitForServerStatus(): void
    {
        $responses = [
            new JsonMockResponse(['server' => ['id' => 1, 'status' => 'starting']]),
            new JsonMockResponse(['server' => ['id' => 1, 'status' => 'running']]),
        ];
        $http = new MockHttpClient($responses);

        $response = $this->cloud($http)->servers()->waitForStatus(1, 'running', 5.0, 0.0);

        $this->assertSame('running', $response->data('server')['status']);
    }
}
