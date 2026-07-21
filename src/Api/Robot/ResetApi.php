<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class ResetApi extends AbstractRobotApi
{
    public function list(): ApiResponse
    {
        return $this->get('/reset');
    }

    public function options(int $serverNumber): ApiResponse
    {
        return $this->get('/reset/'.$serverNumber);
    }

    public function execute(int $serverNumber, string $type = 'hw'): ApiResponse
    {
        return $this->post('/reset/'.$serverNumber, ['type' => $type]);
    }

    public function wake(int $serverNumber): ApiResponse
    {
        return $this->post('/wol/'.$serverNumber);
    }
}
