<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class FirewallApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/firewalls', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/firewalls/'.$id);
    }

    public function create(string $name, array $rules = [], array $options = []): ApiResponse
    {
        return $this->post('/firewalls', array_merge($options, array_filter([
            'name' => $name,
            'rules' => [] !== $rules ? $rules : null,
        ])));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/firewalls/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/firewalls/'.$id);
    }

    public function setRules(int $id, array $rules): ApiResponse
    {
        return $this->post(sprintf('/firewalls/%d/actions/set_rules', $id), ['rules' => $rules]);
    }

    public function applyToResources(int $id, array $resources): ApiResponse
    {
        return $this->post(sprintf('/firewalls/%d/actions/apply_to_resources', $id), ['apply_to' => $resources]);
    }

    public function removeFromResources(int $id, array $resources): ApiResponse
    {
        return $this->post(sprintf('/firewalls/%d/actions/remove_from_resources', $id), ['remove_from' => $resources]);
    }
}
