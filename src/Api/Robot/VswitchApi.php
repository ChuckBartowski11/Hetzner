<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class VswitchApi extends AbstractRobotApi
{
    public function list(): ApiResponse
    {
        return $this->get('/vswitch');
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/vswitch/'.$id);
    }

    public function create(string $name, int $vlan): ApiResponse
    {
        return $this->post('/vswitch', ['name' => $name, 'vlan' => $vlan]);
    }

    public function update(int $id, string $name, int $vlan): ApiResponse
    {
        return $this->post('/vswitch/'.$id, ['name' => $name, 'vlan' => $vlan]);
    }

    public function remove(int $id, string $cancellationDate): ApiResponse
    {
        return $this->delete('/vswitch/'.$id, ['cancellation_date' => $cancellationDate]);
    }

    public function addServers(int $id, array $serverNumbers): ApiResponse
    {
        return $this->post(sprintf('/vswitch/%d/server', $id), ['server' => $serverNumbers]);
    }

    public function removeServers(int $id, array $serverNumbers): ApiResponse
    {
        return $this->delete(sprintf('/vswitch/%d/server', $id), ['server' => $serverNumbers]);
    }
}
