<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Tests\Model;

use ChuckBartowski\HetznerSdk\Client\CloudClient;
use ChuckBartowski\HetznerSdk\Client\DnsClient;
use ChuckBartowski\HetznerSdk\Model\Cloud\Action;
use ChuckBartowski\HetznerSdk\Model\Cloud\Server;
use ChuckBartowski\HetznerSdk\Model\Dns\Record;
use ChuckBartowski\HetznerSdk\Model\Robot\DedicatedServer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

final class ModelHydrationTest extends TestCase
{
    public function testServerModelFromRealisticPayload(): void
    {
        $server = Server::from([
            'id' => 42,
            'name' => 'web01',
            'status' => 'running',
            'public_net' => ['ipv4' => ['ip' => '203.0.113.10']],
            'server_type' => ['name' => 'cx22'],
            'labels' => ['env' => 'prod'],
            'locked' => false,
        ]);

        $this->assertSame(42, $server->id);
        $this->assertSame('running', $server->status);
        $this->assertSame('203.0.113.10', $server->publicNet['ipv4']['ip']);
        $this->assertFalse($server->locked);
    }

    public function testAsUnwrapsEnvelopeIgnoringMeta(): void
    {
        $http = new MockHttpClient(new JsonMockResponse([
            'server' => ['id' => 1, 'name' => 'web01', 'status' => 'off'],
        ]));

        $server = (new CloudClient('T', httpClient: $http))->get('/servers/1')->as(Server::class);

        $this->assertInstanceOf(Server::class, $server);
        $this->assertSame('web01', $server->name);
    }

    public function testAsListHydratesRecords(): void
    {
        $http = new MockHttpClient(new JsonMockResponse([
            'records' => [
                ['id' => 'r1', 'zone_id' => 'z1', 'type' => 'A', 'name' => 'www', 'value' => '203.0.113.10'],
                ['id' => 'r2', 'zone_id' => 'z1', 'type' => 'MX', 'name' => '@', 'value' => '10 mail.example.com.'],
            ],
        ]));

        $records = (new DnsClient('T', httpClient: $http))->get('/records')->asList(Record::class);

        $this->assertCount(2, $records);
        $this->assertSame('www', $records[0]->name);
        $this->assertSame('z1', $records[1]->zoneId);
    }

    public function testActionModelExposesProgress(): void
    {
        $action = Action::from(['id' => 7, 'command' => 'create_server', 'status' => 'running', 'progress' => 50]);

        $this->assertSame(50, $action->progress);
        $this->assertSame('create_server', $action->command);
    }

    public function testRobotServerModelUnwrapsWrapper(): void
    {
        $server = DedicatedServer::from([
            'server' => [
                'server_number' => 321,
                'server_name' => 'db01',
                'server_ip' => '203.0.113.50',
                'product' => 'AX41-NVMe',
                'dc' => 'FSN1-DC14',
                'status' => 'ready',
                'cancelled' => false,
            ],
        ]);

        $this->assertSame(321, $server->serverNumber);
        $this->assertSame('AX41-NVMe', $server->product);
        $this->assertFalse($server->cancelled);
    }
}
