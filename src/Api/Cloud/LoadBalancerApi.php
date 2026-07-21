<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class LoadBalancerApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/load_balancers', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/load_balancers/'.$id);
    }

    public function create(string $name, string $type, array $options = []): ApiResponse
    {
        return $this->post('/load_balancers', array_merge($options, [
            'name' => $name,
            'load_balancer_type' => $type,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/load_balancers/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/load_balancers/'.$id);
    }

    public function metrics(int $id, string $type, string $start, string $end): ApiResponse
    {
        return $this->get(sprintf('/load_balancers/%d/metrics', $id), [
            'type' => $type,
            'start' => $start,
            'end' => $end,
        ]);
    }

    public function addService(int $id, array $service): ApiResponse
    {
        return $this->action($id, 'add_service', $service);
    }

    public function updateService(int $id, array $service): ApiResponse
    {
        return $this->action($id, 'update_service', $service);
    }

    public function deleteService(int $id, int $listenPort): ApiResponse
    {
        return $this->action($id, 'delete_service', ['listen_port' => $listenPort]);
    }

    public function addTarget(int $id, array $target): ApiResponse
    {
        return $this->action($id, 'add_target', $target);
    }

    public function removeTarget(int $id, array $target): ApiResponse
    {
        return $this->action($id, 'remove_target', $target);
    }

    public function changeAlgorithm(int $id, string $type): ApiResponse
    {
        return $this->action($id, 'change_algorithm', ['type' => $type]);
    }

    public function changeType(int $id, string $type): ApiResponse
    {
        return $this->action($id, 'change_type', ['load_balancer_type' => $type]);
    }

    public function attachToNetwork(int $id, int $networkId, ?string $ip = null): ApiResponse
    {
        return $this->action($id, 'attach_to_network', array_filter([
            'network' => $networkId,
            'ip' => $ip,
        ]));
    }

    public function detachFromNetwork(int $id, int $networkId): ApiResponse
    {
        return $this->action($id, 'detach_from_network', ['network' => $networkId]);
    }

    public function enablePublicInterface(int $id): ApiResponse
    {
        return $this->action($id, 'enable_public_interface');
    }

    public function disablePublicInterface(int $id): ApiResponse
    {
        return $this->action($id, 'disable_public_interface');
    }

    public function changeDnsPtr(int $id, string $ip, ?string $dnsPtr): ApiResponse
    {
        return $this->action($id, 'change_dns_ptr', ['ip' => $ip, 'dns_ptr' => $dnsPtr]);
    }

    public function changeProtection(int $id, bool $delete): ApiResponse
    {
        return $this->action($id, 'change_protection', ['delete' => $delete]);
    }

    private function action(int $id, string $name, array $params = []): ApiResponse
    {
        return $this->post(sprintf('/load_balancers/%d/actions/%s', $id, $name), $params);
    }
}
