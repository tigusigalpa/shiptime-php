<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents location information
 */
class LocationModel
{
    /**
     * @param string|null $postalCode Postal code
     * @param string|null $city City
     * @param string|null $state State
     */
    public function __construct(
        public readonly ?string $postalCode = null,
        public readonly ?string $city = null,
        public readonly ?string $state = null
    ) {
    }

    /**
     * Create from array
     *
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            postalCode: $data['postalCode'] ?? null,
            city: $data['city'] ?? null,
            state: $data['state'] ?? null
        );
    }
}
