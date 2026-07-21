<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk;

use ChuckBartowski\HetznerSdk\Api\Cloud\ActionApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\CatalogApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\CertificateApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\FirewallApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\FloatingIpApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\ImageApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\LoadBalancerApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\NetworkApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\PlacementGroupApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\PrimaryIpApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\ServerApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\SshKeyApi;
use ChuckBartowski\HetznerSdk\Api\Cloud\VolumeApi;
use ChuckBartowski\HetznerSdk\Client\CloudClient;

final class HetznerCloud
{
    private array $apis = [];

    public function __construct(private readonly CloudClient $client)
    {
    }

    public function client(): CloudClient
    {
        return $this->client;
    }

    public function servers(): ServerApi
    {
        return $this->apis[ServerApi::class] ??= new ServerApi($this->client);
    }

    public function volumes(): VolumeApi
    {
        return $this->apis[VolumeApi::class] ??= new VolumeApi($this->client);
    }

    public function images(): ImageApi
    {
        return $this->apis[ImageApi::class] ??= new ImageApi($this->client);
    }

    public function networks(): NetworkApi
    {
        return $this->apis[NetworkApi::class] ??= new NetworkApi($this->client);
    }

    public function firewalls(): FirewallApi
    {
        return $this->apis[FirewallApi::class] ??= new FirewallApi($this->client);
    }

    public function floatingIps(): FloatingIpApi
    {
        return $this->apis[FloatingIpApi::class] ??= new FloatingIpApi($this->client);
    }

    public function primaryIps(): PrimaryIpApi
    {
        return $this->apis[PrimaryIpApi::class] ??= new PrimaryIpApi($this->client);
    }

    public function loadBalancers(): LoadBalancerApi
    {
        return $this->apis[LoadBalancerApi::class] ??= new LoadBalancerApi($this->client);
    }

    public function certificates(): CertificateApi
    {
        return $this->apis[CertificateApi::class] ??= new CertificateApi($this->client);
    }

    public function placementGroups(): PlacementGroupApi
    {
        return $this->apis[PlacementGroupApi::class] ??= new PlacementGroupApi($this->client);
    }

    public function sshKeys(): SshKeyApi
    {
        return $this->apis[SshKeyApi::class] ??= new SshKeyApi($this->client);
    }

    public function actions(): ActionApi
    {
        return $this->apis[ActionApi::class] ??= new ActionApi($this->client);
    }

    public function catalog(): CatalogApi
    {
        return $this->apis[CatalogApi::class] ??= new CatalogApi($this->client);
    }
}
