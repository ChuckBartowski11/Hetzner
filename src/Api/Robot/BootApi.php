<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class BootApi extends AbstractRobotApi
{
    public function status(int $serverNumber): ApiResponse
    {
        return $this->get('/boot/'.$serverNumber);
    }

    public function rescueStatus(int $serverNumber): ApiResponse
    {
        return $this->get(sprintf('/boot/%d/rescue', $serverNumber));
    }

    public function activateRescue(int $serverNumber, string $os = 'linux', array $sshKeyFingerprints = []): ApiResponse
    {
        return $this->post(sprintf('/boot/%d/rescue', $serverNumber), array_filter([
            'os' => $os,
            'authorized_key' => [] !== $sshKeyFingerprints ? $sshKeyFingerprints : null,
        ]));
    }

    public function deactivateRescue(int $serverNumber): ApiResponse
    {
        return $this->delete(sprintf('/boot/%d/rescue', $serverNumber));
    }

    public function linuxStatus(int $serverNumber): ApiResponse
    {
        return $this->get(sprintf('/boot/%d/linux', $serverNumber));
    }

    public function activateLinux(int $serverNumber, string $dist, string $lang = 'en', array $sshKeyFingerprints = []): ApiResponse
    {
        return $this->post(sprintf('/boot/%d/linux', $serverNumber), array_filter([
            'dist' => $dist,
            'lang' => $lang,
            'authorized_key' => [] !== $sshKeyFingerprints ? $sshKeyFingerprints : null,
        ]));
    }

    public function deactivateLinux(int $serverNumber): ApiResponse
    {
        return $this->delete(sprintf('/boot/%d/linux', $serverNumber));
    }
}
