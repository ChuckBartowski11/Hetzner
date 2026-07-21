<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class NetworkApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/networks', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/networks/'.$id);
    }

    public function create(string $name, string $ipRange, array $options = []): ApiResponse
    {
        return $this->post('/networks', array_merge($options, [
            'name' => $name,
            'ip_range' => $ipRange,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/networks/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/networks/'.$id);
    }

    public function addSubnet(int $id, string $type, string $networkZone, ?string $ipRange = null): ApiResponse
    {
        return $this->post(sprintf('/networks/%d/actions/add_subnet', $id), array_filter([
            'type' => $type,
            'network_zone' => $networkZone,
            'ip_range' => $ipRange,
        ]));
    }

    public function deleteSubnet(int $id, string $ipRange): ApiResponse
    {
        return $this->post(sprintf('/networks/%d/actions/delete_subnet', $id), ['ip_range' => $ipRange]);
    }

    public function addRoute(int $id, string $destination, string $gateway): ApiResponse
    {
        return $this->post(sprintf('/networks/%d/actions/add_route', $id), [
            'destination' => $destination,
            'gateway' => $gateway,
        ]);
    }

    public function deleteRoute(int $id, string $destination, string $gateway): ApiResponse
    {
        return $this->post(sprintf('/networks/%d/actions/delete_route', $id), [
            'destination' => $destination,
            'gateway' => $gateway,
        ]);
    }

    public function changeIpRange(int $id, string $ipRange): ApiResponse
    {
        return $this->post(sprintf('/networks/%d/actions/change_ip_range', $id), ['ip_range' => $ipRange]);
    }

    public function changeProtection(int $id, bool $delete): ApiResponse
    {
        return $this->post(sprintf('/networks/%d/actions/change_protection', $id), ['delete' => $delete]);
    }
}
