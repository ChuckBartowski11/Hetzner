<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class FloatingIpApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/floating_ips', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/floating_ips/'.$id);
    }

    public function create(string $type, array $options = []): ApiResponse
    {
        return $this->post('/floating_ips', array_merge($options, ['type' => $type]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/floating_ips/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/floating_ips/'.$id);
    }

    public function assign(int $id, int $serverId): ApiResponse
    {
        return $this->post(sprintf('/floating_ips/%d/actions/assign', $id), ['server' => $serverId]);
    }

    public function unassign(int $id): ApiResponse
    {
        return $this->post(sprintf('/floating_ips/%d/actions/unassign', $id));
    }

    public function changeDnsPtr(int $id, string $ip, ?string $dnsPtr): ApiResponse
    {
        return $this->post(sprintf('/floating_ips/%d/actions/change_dns_ptr', $id), ['ip' => $ip, 'dns_ptr' => $dnsPtr]);
    }

    public function changeProtection(int $id, bool $delete): ApiResponse
    {
        return $this->post(sprintf('/floating_ips/%d/actions/change_protection', $id), ['delete' => $delete]);
    }
}
