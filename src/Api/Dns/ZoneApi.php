<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Dns;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class ZoneApi extends AbstractDnsApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/zones', $query);
    }

    public function find(string $id): ApiResponse
    {
        return $this->get('/zones/'.$id);
    }

    public function create(string $name, int $ttl = 86400): ApiResponse
    {
        return $this->post('/zones', ['name' => $name, 'ttl' => $ttl]);
    }

    public function update(string $id, array $fields): ApiResponse
    {
        return $this->put('/zones/'.$id, $fields);
    }

    public function remove(string $id): ApiResponse
    {
        return $this->delete('/zones/'.$id);
    }

    public function importZoneFile(string $id, string $zoneFile): ApiResponse
    {
        return $this->post(sprintf('/zones/%s/import', $id), [], $zoneFile);
    }

    public function exportZoneFile(string $id): ApiResponse
    {
        return $this->get(sprintf('/zones/%s/export', $id));
    }

    public function validateZoneFile(string $zoneFile): ApiResponse
    {
        return $this->post('/zones/file/validate', [], $zoneFile);
    }
}
