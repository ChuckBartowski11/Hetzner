<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Server
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $status = null,
        public ?string $created = null,
        public ?array $publicNet = null,
        public array $privateNet = [],
        public ?array $serverType = null,
        public ?array $location = null,
        public ?array $image = null,
        public ?array $iso = null,
        public ?bool $rescueEnabled = null,
        public ?bool $locked = null,
        public ?string $backupWindow = null,
        public ?int $outgoingTraffic = null,
        public ?int $ingoingTraffic = null,
        public ?int $includedTraffic = null,
        public ?array $protection = null,
        public ?array $labels = null,
        public array $volumes = [],
        public array $loadBalancers = [],
        public ?float $primaryDiskSize = null,
        public ?array $placementGroup = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['status']) && \is_scalar($data['status']) ? (string) $data['status'] : null,
            isset($data['created']) && \is_scalar($data['created']) ? (string) $data['created'] : null,
            \is_array($data['public_net'] ?? null) ? $data['public_net'] : null,
            \is_array($data['private_net'] ?? null) ? $data['private_net'] : [],
            \is_array($data['server_type'] ?? null) ? $data['server_type'] : null,
            \is_array($data['location'] ?? null) ? $data['location'] : null,
            \is_array($data['image'] ?? null) ? $data['image'] : null,
            \is_array($data['iso'] ?? null) ? $data['iso'] : null,
            isset($data['rescue_enabled']) ? (bool) $data['rescue_enabled'] : null,
            isset($data['locked']) ? (bool) $data['locked'] : null,
            isset($data['backup_window']) && \is_scalar($data['backup_window']) ? (string) $data['backup_window'] : null,
            isset($data['outgoing_traffic']) && \is_numeric($data['outgoing_traffic']) ? (int) $data['outgoing_traffic'] : null,
            isset($data['ingoing_traffic']) && \is_numeric($data['ingoing_traffic']) ? (int) $data['ingoing_traffic'] : null,
            isset($data['included_traffic']) && \is_numeric($data['included_traffic']) ? (int) $data['included_traffic'] : null,
            \is_array($data['protection'] ?? null) ? $data['protection'] : null,
            \is_array($data['labels'] ?? null) ? $data['labels'] : null,
            \is_array($data['volumes'] ?? null) ? $data['volumes'] : [],
            \is_array($data['load_balancers'] ?? null) ? $data['load_balancers'] : [],
            isset($data['primary_disk_size']) && \is_numeric($data['primary_disk_size']) ? (float) $data['primary_disk_size'] : null,
            \is_array($data['placement_group'] ?? null) ? $data['placement_group'] : null,
            $data,
        );
    }
}
