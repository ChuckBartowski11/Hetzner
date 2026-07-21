<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk;

use ChuckBartowski\HetznerSdk\Api\Dns\RecordApi;
use ChuckBartowski\HetznerSdk\Api\Dns\ZoneApi;
use ChuckBartowski\HetznerSdk\Client\DnsClient;

final class HetznerDns
{
    private array $apis = [];

    public function __construct(private readonly DnsClient $client)
    {
    }

    public function client(): DnsClient
    {
        return $this->client;
    }

    public function zones(): ZoneApi
    {
        return $this->apis[ZoneApi::class] ??= new ZoneApi($this->client);
    }

    public function records(): RecordApi
    {
        return $this->apis[RecordApi::class] ??= new RecordApi($this->client);
    }
}
