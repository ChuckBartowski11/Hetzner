<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class SshKeyApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/ssh_keys', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/ssh_keys/'.$id);
    }

    public function create(string $name, string $publicKey, array $labels = []): ApiResponse
    {
        return $this->post('/ssh_keys', array_filter([
            'name' => $name,
            'public_key' => $publicKey,
            'labels' => [] !== $labels ? $labels : null,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/ssh_keys/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/ssh_keys/'.$id);
    }
}
