<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk\Model\Cloud;

final readonly class Location
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $country = null,
        public ?string $city = null,
        public ?float $latitude = null,
        public ?float $longitude = null,
        public ?string $networkZone = null,
        public array $raw = [],
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            isset($data['id']) && \is_numeric($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) && \is_scalar($data['name']) ? (string) $data['name'] : null,
            isset($data['description']) && \is_scalar($data['description']) ? (string) $data['description'] : null,
            isset($data['country']) && \is_scalar($data['country']) ? (string) $data['country'] : null,
            isset($data['city']) && \is_scalar($data['city']) ? (string) $data['city'] : null,
            isset($data['latitude']) && \is_numeric($data['latitude']) ? (float) $data['latitude'] : null,
            isset($data['longitude']) && \is_numeric($data['longitude']) ? (float) $data['longitude'] : null,
            isset($data['network_zone']) && \is_scalar($data['network_zone']) ? (string) $data['network_zone'] : null,
            $data,
        );
    }
}
