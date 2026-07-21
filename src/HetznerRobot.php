<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk;

use ChuckBartowski\HetznerSdk\Api\Robot\BootApi;
use ChuckBartowski\HetznerSdk\Api\Robot\DedicatedServerApi;
use ChuckBartowski\HetznerSdk\Api\Robot\IpApi;
use ChuckBartowski\HetznerSdk\Api\Robot\RdnsApi;
use ChuckBartowski\HetznerSdk\Api\Robot\ResetApi;
use ChuckBartowski\HetznerSdk\Api\Robot\RobotFirewallApi;
use ChuckBartowski\HetznerSdk\Api\Robot\RobotKeyApi;
use ChuckBartowski\HetznerSdk\Api\Robot\VswitchApi;
use ChuckBartowski\HetznerSdk\Client\RobotClient;

final class HetznerRobot
{
    private array $apis = [];

    public function __construct(private readonly RobotClient $client)
    {
    }

    public function client(): RobotClient
    {
        return $this->client;
    }

    public function servers(): DedicatedServerApi
    {
        return $this->apis[DedicatedServerApi::class] ??= new DedicatedServerApi($this->client);
    }

    public function reset(): ResetApi
    {
        return $this->apis[ResetApi::class] ??= new ResetApi($this->client);
    }

    public function boot(): BootApi
    {
        return $this->apis[BootApi::class] ??= new BootApi($this->client);
    }

    public function rdns(): RdnsApi
    {
        return $this->apis[RdnsApi::class] ??= new RdnsApi($this->client);
    }

    public function ips(): IpApi
    {
        return $this->apis[IpApi::class] ??= new IpApi($this->client);
    }

    public function vswitches(): VswitchApi
    {
        return $this->apis[VswitchApi::class] ??= new VswitchApi($this->client);
    }

    public function firewalls(): RobotFirewallApi
    {
        return $this->apis[RobotFirewallApi::class] ??= new RobotFirewallApi($this->client);
    }

    public function keys(): RobotKeyApi
    {
        return $this->apis[RobotKeyApi::class] ??= new RobotKeyApi($this->client);
    }
}
