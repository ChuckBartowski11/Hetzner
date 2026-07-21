<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class PrimaryIpApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/primary_ips', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/primary_ips/'.$id);
    }

    public function create(string $name, string $type, array $options = []): ApiResponse
    {
        return $this->post('/primary_ips', array_merge($options, [
            'name' => $name,
            'type' => $type,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/primary_ips/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/primary_ips/'.$id);
    }

    public function assign(int $id, int $assigneeId, string $assigneeType = 'server'): ApiResponse
    {
        return $this->post(sprintf('/primary_ips/%d/actions/assign', $id), [
            'assignee_id' => $assigneeId,
            'assignee_type' => $assigneeType,
        ]);
    }

    public function unassign(int $id): ApiResponse
    {
        return $this->post(sprintf('/primary_ips/%d/actions/unassign', $id));
    }

    public function changeDnsPtr(int $id, string $ip, ?string $dnsPtr): ApiResponse
    {
        return $this->post(sprintf('/primary_ips/%d/actions/change_dns_ptr', $id), ['ip' => $ip, 'dns_ptr' => $dnsPtr]);
    }

    public function changeProtection(int $id, bool $delete): ApiResponse
    {
        return $this->post(sprintf('/primary_ips/%d/actions/change_protection', $id), ['delete' => $delete]);
    }
}
