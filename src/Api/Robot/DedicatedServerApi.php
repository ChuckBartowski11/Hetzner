<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Api\Robot;

use ChuckBartowski\HetznerSdk\Response\ApiResponse;

final class DedicatedServerApi extends AbstractRobotApi
{
    public function list(): ApiResponse
    {
        return $this->get('/server');
    }

    public function find(int $serverNumber): ApiResponse
    {
        return $this->get('/server/'.$serverNumber);
    }

    public function rename(int $serverNumber, string $name): ApiResponse
    {
        return $this->post('/server/'.$serverNumber, ['server_name' => $name]);
    }

    public function cancellationStatus(int $serverNumber): ApiResponse
    {
        return $this->get(sprintf('/server/%d/cancellation', $serverNumber));
    }

    public function cancel(int $serverNumber, string $cancellationDate, ?string $reason = null): ApiResponse
    {
        return $this->post(sprintf('/server/%d/cancellation', $serverNumber), array_filter([
            'cancellation_date' => $cancellationDate,
            'cancellation_reason' => $reason,
        ]));
    }

    public function revokeCancellation(int $serverNumber): ApiResponse
    {
        return $this->delete(sprintf('/server/%d/cancellation', $serverNumber));
    }
}
