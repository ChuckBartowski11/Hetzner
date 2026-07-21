<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class RobotFirewallApi extends AbstractRobotApi
{
    public function find(int $serverNumber): ApiResponse
    {
        return $this->get('/firewall/'.$serverNumber);
    }

    public function apply(int $serverNumber, array $config): ApiResponse
    {
        return $this->post('/firewall/'.$serverNumber, $config);
    }

    public function remove(int $serverNumber): ApiResponse
    {
        return $this->delete('/firewall/'.$serverNumber);
    }

    public function templates(): ApiResponse
    {
        return $this->get('/firewall/template');
    }

    public function template(int $templateId): ApiResponse
    {
        return $this->get('/firewall/template/'.$templateId);
    }

    public function createTemplate(array $config): ApiResponse
    {
        return $this->post('/firewall/template', $config);
    }
}
