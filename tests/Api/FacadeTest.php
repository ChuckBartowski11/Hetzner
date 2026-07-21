<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Tests\Api;

use ChuckBartowski\HetznerSdk\Client\CloudClient;
use ChuckBartowski\HetznerSdk\Client\DnsClient;
use ChuckBartowski\HetznerSdk\Client\RobotClient;
use ChuckBartowski\HetznerSdk\HetznerCloud;
use ChuckBartowski\HetznerSdk\HetznerDns;
use ChuckBartowski\HetznerSdk\HetznerRobot;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

final class FacadeTest extends TestCase
{
    public function testServerCreatePayload(): void
    {
        $http = new MockHttpClient(function (string $method, string $url, array $options): JsonMockResponse {
            $this->assertSame('POST', $method);
            $this->assertStringEndsWith('/v1/servers', $url);
            $body = json_decode($options['body'], true);
            $this->assertSame('web01', $body['name']);
            $this->assertSame('cx22', $body['server_type']);
            $this->assertSame('ubuntu-24.04', $body['image']);

            return new JsonMockResponse(['server' => ['id' => 1], 'action' => ['id' => 2, 'status' => 'running']], ['http_code' => 201]);
        });

        (new HetznerCloud(new CloudClient('T', httpClient: $http)))->servers()->create('web01', 'cx22', 'ubuntu-24.04');
    }

    public function testServerActionPath(): void
    {
        $http = new MockHttpClient(function (string $method, string $url): JsonMockResponse {
            $this->assertStringEndsWith('/v1/servers/42/actions/enable_rescue', $url);

            return new JsonMockResponse(['action' => ['id' => 1], 'root_password' => 'xyz']);
        });

        (new HetznerCloud(new CloudClient('T', httpClient: $http)))->servers()->enableRescue(42);
    }

    public function testRobotRescueActivation(): void
    {
        $http = new MockHttpClient(function (string $method, string $url, array $options): JsonMockResponse {
            $this->assertSame('POST', $method);
            $this->assertStringEndsWith('/boot/321/rescue', $url);
            $this->assertStringContainsString('os=linux', $options['body']);

            return new JsonMockResponse(['rescue' => ['os' => 'linux', 'active' => true, 'password' => 'xyz']]);
        });

        (new HetznerRobot(new RobotClient('u', 'p', httpClient: $http)))->boot()->activateRescue(321);
    }

    public function testRobotRdnsSet(): void
    {
        $http = new MockHttpClient(function (string $method, string $url, array $options): JsonMockResponse {
            $this->assertSame('PUT', $method);
            $this->assertStringEndsWith('/rdns/203.0.113.10', $url);
            $this->assertStringContainsString('ptr=mail.example.com', $options['body']);

            return new JsonMockResponse(['rdns' => ['ip' => '203.0.113.10', 'ptr' => 'mail.example.com']]);
        });

        (new HetznerRobot(new RobotClient('u', 'p', httpClient: $http)))->rdns()->set('203.0.113.10', 'mail.example.com');
    }

    public function testDnsRecordCreatePayload(): void
    {
        $http = new MockHttpClient(function (string $method, string $url, array $options): JsonMockResponse {
            $this->assertStringEndsWith('/api/v1/records', $url);
            $body = json_decode($options['body'], true);
            $this->assertSame(['zone_id' => 'z1', 'type' => 'A', 'name' => 'www', 'value' => '203.0.113.10', 'ttl' => 3600], $body);

            return new JsonMockResponse(['record' => ['id' => 'r1']]);
        });

        (new HetznerDns(new DnsClient('T', httpClient: $http)))->records()->create('z1', 'A', 'www', '203.0.113.10', 3600);
    }

    public function testFacadesCacheApiInstances(): void
    {
        $cloud = new HetznerCloud(new CloudClient('T', httpClient: new MockHttpClient()));
        $robot = new HetznerRobot(new RobotClient('u', 'p', httpClient: new MockHttpClient()));
        $dns = new HetznerDns(new DnsClient('T', httpClient: new MockHttpClient()));

        $this->assertSame($cloud->servers(), $cloud->servers());
        $this->assertSame($robot->boot(), $robot->boot());
        $this->assertSame($dns->zones(), $dns->zones());
    }
}
