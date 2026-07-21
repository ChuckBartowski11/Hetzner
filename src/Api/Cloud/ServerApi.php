<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Cloud;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class ServerApi extends AbstractCloudApi
{
    public function list(array $query = []): ApiResponse
    {
        return $this->get('/servers', $query);
    }

    public function find(int $id): ApiResponse
    {
        return $this->get('/servers/'.$id);
    }

    public function create(string $name, string $serverType, string $image, array $options = []): ApiResponse
    {
        return $this->post('/servers', array_merge($options, [
            'name' => $name,
            'server_type' => $serverType,
            'image' => $image,
        ]));
    }

    public function update(int $id, array $fields): ApiResponse
    {
        return $this->put('/servers/'.$id, $fields);
    }

    public function remove(int $id): ApiResponse
    {
        return $this->delete('/servers/'.$id);
    }

    public function metrics(int $id, string $type, string $start, string $end, array $query = []): ApiResponse
    {
        return $this->get(sprintf('/servers/%d/metrics', $id), array_merge($query, [
            'type' => $type,
            'start' => $start,
            'end' => $end,
        ]));
    }

    public function actions(int $id): ApiResponse
    {
        return $this->get(sprintf('/servers/%d/actions', $id));
    }

    public function powerOn(int $id): ApiResponse
    {
        return $this->action($id, 'poweron');
    }

    public function powerOff(int $id): ApiResponse
    {
        return $this->action($id, 'poweroff');
    }

    public function reboot(int $id): ApiResponse
    {
        return $this->action($id, 'reboot');
    }

    public function reset(int $id): ApiResponse
    {
        return $this->action($id, 'reset');
    }

    public function shutdown(int $id): ApiResponse
    {
        return $this->action($id, 'shutdown');
    }

    public function resetPassword(int $id): ApiResponse
    {
        return $this->action($id, 'reset_password');
    }

    public function enableRescue(int $id, string $type = 'linux64', array $sshKeys = []): ApiResponse
    {
        return $this->action($id, 'enable_rescue', array_filter([
            'type' => $type,
            'ssh_keys' => [] !== $sshKeys ? $sshKeys : null,
        ]));
    }

    public function disableRescue(int $id): ApiResponse
    {
        return $this->action($id, 'disable_rescue');
    }

    public function createImage(int $id, array $options = []): ApiResponse
    {
        return $this->action($id, 'create_image', $options);
    }

    public function rebuild(int $id, string $image): ApiResponse
    {
        return $this->action($id, 'rebuild', ['image' => $image]);
    }

    public function changeType(int $id, string $serverType, bool $upgradeDisk = false): ApiResponse
    {
        return $this->action($id, 'change_type', [
            'server_type' => $serverType,
            'upgrade_disk' => $upgradeDisk,
        ]);
    }

    public function enableBackup(int $id): ApiResponse
    {
        return $this->action($id, 'enable_backup');
    }

    public function disableBackup(int $id): ApiResponse
    {
        return $this->action($id, 'disable_backup');
    }

    public function attachIso(int $id, string $iso): ApiResponse
    {
        return $this->action($id, 'attach_iso', ['iso' => $iso]);
    }

    public function detachIso(int $id): ApiResponse
    {
        return $this->action($id, 'detach_iso');
    }

    public function changeDnsPtr(int $id, string $ip, ?string $dnsPtr): ApiResponse
    {
        return $this->action($id, 'change_dns_ptr', ['ip' => $ip, 'dns_ptr' => $dnsPtr]);
    }

    public function changeProtection(int $id, bool $delete, bool $rebuild): ApiResponse
    {
        return $this->action($id, 'change_protection', ['delete' => $delete, 'rebuild' => $rebuild]);
    }

    public function requestConsole(int $id): ApiResponse
    {
        return $this->action($id, 'request_console');
    }

    public function attachToNetwork(int $id, int $networkId, array $options = []): ApiResponse
    {
        return $this->action($id, 'attach_to_network', array_merge($options, ['network' => $networkId]));
    }

    public function detachFromNetwork(int $id, int $networkId): ApiResponse
    {
        return $this->action($id, 'detach_from_network', ['network' => $networkId]);
    }

    public function changeAliasIps(int $id, int $networkId, array $aliasIps): ApiResponse
    {
        return $this->action($id, 'change_alias_ips', ['network' => $networkId, 'alias_ips' => $aliasIps]);
    }

    public function addToPlacementGroup(int $id, int $placementGroupId): ApiResponse
    {
        return $this->action($id, 'add_to_placement_group', ['placement_group' => $placementGroupId]);
    }

    public function removeFromPlacementGroup(int $id): ApiResponse
    {
        return $this->action($id, 'remove_from_placement_group');
    }

    public function waitForStatus(int $id, string|array $statuses = 'running', float $timeout = 300.0, float $interval = 2.0): ApiResponse
    {
        return $this->waitUntil(
            fn (): ApiResponse => $this->find($id),
            static fn (ApiResponse $r): mixed => $r->data('server')['status'] ?? null,
            (array) $statuses,
            [],
            $timeout,
            $interval,
            sprintf('cloud server %d', $id),
        );
    }

    private function action(int $id, string $name, array $params = []): ApiResponse
    {
        return $this->post(sprintf('/servers/%d/actions/%s', $id, $name), $params);
    }
}
