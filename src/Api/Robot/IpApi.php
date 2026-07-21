<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class IpApi extends AbstractRobotApi
{
    public function list(?int $serverNumber = null): ApiResponse
    {
        return $this->get('/ip', array_filter(['server_number' => $serverNumber]));
    }

    public function find(string $ip): ApiResponse
    {
        return $this->get('/ip/'.rawurlencode($ip));
    }

    public function updateTrafficWarnings(string $ip, array $settings): ApiResponse
    {
        return $this->post('/ip/'.rawurlencode($ip), $settings);
    }

    public function macAddress(string $ip): ApiResponse
    {
        return $this->get(sprintf('/ip/%s/mac', rawurlencode($ip)));
    }

    public function generateMac(string $ip): ApiResponse
    {
        return $this->put(sprintf('/ip/%s/mac', rawurlencode($ip)));
    }

    public function deleteMac(string $ip): ApiResponse
    {
        return $this->delete(sprintf('/ip/%s/mac', rawurlencode($ip)));
    }

    public function subnets(?int $serverNumber = null): ApiResponse
    {
        return $this->get('/subnet', array_filter(['server_number' => $serverNumber]));
    }

    public function subnet(string $netIp): ApiResponse
    {
        return $this->get('/subnet/'.rawurlencode($netIp));
    }
}
