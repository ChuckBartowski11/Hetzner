<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class RobotKeyApi extends AbstractRobotApi
{
    public function list(): ApiResponse
    {
        return $this->get('/key');
    }

    public function find(string $fingerprint): ApiResponse
    {
        return $this->get('/key/'.rawurlencode($fingerprint));
    }

    public function create(string $name, string $data): ApiResponse
    {
        return $this->post('/key', ['name' => $name, 'data' => $data]);
    }

    public function rename(string $fingerprint, string $name): ApiResponse
    {
        return $this->post('/key/'.rawurlencode($fingerprint), ['name' => $name]);
    }

    public function remove(string $fingerprint): ApiResponse
    {
        return $this->delete('/key/'.rawurlencode($fingerprint));
    }
}
