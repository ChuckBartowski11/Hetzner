<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class ImageApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/images', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/images/'.$id);
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/images/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/images/'.$id);
    }

    public function changeProtection(int $id, bool $delete): ApiResponse
    {
        return $this->post(sprintf('/images/%d/actions/change_protection', $id), ['delete' => $delete]);
    }
}
