<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Dns;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class RecordApi extends AbstractDnsApi
{
    public function list(string $zoneId, array $query = []): ApiResponse
    {
        return $this->get('/records', array_merge($query, ['zone_id' => $zoneId]));
    }

    public function find(string $id): ApiResponse
    {
        return $this->get('/records/'.$id);
    }

    public function create(string $zoneId, string $type, string $name, string $value, ?int $ttl = null): ApiResponse
    {
        return $this->post('/records', array_filter([
            'zone_id' => $zoneId,
            'type' => $type,
            'name' => $name,
            'value' => $value,
            'ttl' => $ttl,
        ], static fn (mixed $v): bool => null !== $v));
    }

    public function update(string $id, string $zoneId, string $type, string $name, string $value, ?int $ttl = null): ApiResponse
    {
        return $this->put('/records/'.$id, array_filter([
            'zone_id' => $zoneId,
            'type' => $type,
            'name' => $name,
            'value' => $value,
            'ttl' => $ttl,
        ], static fn (mixed $v): bool => null !== $v));
    }

    public function remove(string $id): ApiResponse
    {
        return $this->delete('/records/'.$id);
    }

    public function bulkCreate(array $records): ApiResponse
    {
        return $this->post('/records/bulk', ['records' => $records]);
    }

    public function bulkUpdate(array $records): ApiResponse
    {
        return $this->put('/records/bulk', ['records' => $records]);
    }
}
