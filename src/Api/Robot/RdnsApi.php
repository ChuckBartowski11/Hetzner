<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class RdnsApi extends AbstractRobotApi
{
    public function list(): ApiResponse
    {
        return $this->get('/rdns');
    }

    public function find(string $ip): ApiResponse
    {
        return $this->get('/rdns/'.rawurlencode($ip));
    }

    public function set(string $ip, string $ptr): ApiResponse
    {
        return $this->put('/rdns/'.rawurlencode($ip), ['ptr' => $ptr]);
    }

    public function remove(string $ip): ApiResponse
    {
        return $this->delete('/rdns/'.rawurlencode($ip));
    }
}
