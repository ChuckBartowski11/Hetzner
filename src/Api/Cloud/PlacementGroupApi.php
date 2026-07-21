<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class PlacementGroupApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/placement_groups', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/placement_groups/'.$id);
    }

    public function create(string $name, string $type = 'spread', array $options = []): ApiResponse
    {
        return $this->post('/placement_groups', array_merge($options, [
            'name' => $name,
            'type' => $type,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/placement_groups/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/placement_groups/'.$id);
    }
}
