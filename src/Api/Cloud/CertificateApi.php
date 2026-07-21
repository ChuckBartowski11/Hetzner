<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class CertificateApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/certificates', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/certificates/'.$id);
    }

    public function createManaged(string $name, array $domainNames, array $options = []): ApiResponse
    {
        return $this->post('/certificates', array_merge($options, [
            'name' => $name,
            'type' => 'managed',
            'domain_names' => $domainNames,
        ]));
    }

    public function upload(string $name, string $certificate, string $privateKey, array $options = []): ApiResponse
    {
        return $this->post('/certificates', array_merge($options, [
            'name' => $name,
            'type' => 'uploaded',
            'certificate' => $certificate,
            'private_key' => $privateKey,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/certificates/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/certificates/'.$id);
    }

    public function retry(int $id): ApiResponse
    {
        return $this->post(sprintf('/certificates/%d/actions/retry', $id));
    }
}
