<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class VolumeApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/volumes', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/volumes/'.$id);
    }

    public function create(string $name, int $sizeGb, array $options = []): ApiResponse
    {
        return $this->post('/volumes', array_merge($options, [
            'name' => $name,
            'size' => $sizeGb,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/volumes/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/volumes/'.$id);
    }

    public function attach(int $id, int $serverId, bool $automount = false): ApiResponse
    {
        return $this->post(sprintf('/volumes/%d/actions/attach', $id), [
            'server' => $serverId,
            'automount' => $automount,
        ]);
    }

    public function detach(int $id): ApiResponse
    {
        return $this->post(sprintf('/volumes/%d/actions/detach', $id));
    }

    public function resize(int $id, int $sizeGb): ApiResponse
    {
        return $this->post(sprintf('/volumes/%d/actions/resize', $id), ['size' => $sizeGb]);
    }

    public function changeProtection(int $id, bool $delete): ApiResponse
    {
        return $this->post(sprintf('/volumes/%d/actions/change_protection', $id), ['delete' => $delete]);
    }
}
