<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class CatalogApi extends AbstractCloudApi
{
    public function serverTypes(array $query = []): ApiResponse
    {
        return $this->get('/server_types', $query);
    }

    public function serverType(int $id): ApiResponse
    {
        return $this->get('/server_types/'.$id);
    }

    public function loadBalancerTypes(array $query = []): ApiResponse
    {
        return $this->get('/load_balancer_types', $query);
    }

    public function locations(array $query = []): ApiResponse
    {
        return $this->get('/locations', $query);
    }

    public function datacenters(array $query = []): ApiResponse
    {
        return $this->get('/datacenters', $query);
    }

    public function isos(array $query = []): ApiResponse
    {
        return $this->get('/isos', $query);
    }

    public function pricing(): ApiResponse
    {
        return $this->get('/pricing');
    }
}
