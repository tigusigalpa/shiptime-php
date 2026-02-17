<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a pickup address
 */
class PickupAddress
{
    /**
     * @param string|null $companyName Company name
     * @param string|null $attention Recipient's name
     * @param string|null $phone Phone number
     * @param string|null $streetAddress Street address
     * @param string|null $streetAddress2 Street address line 2
     * @param string|null $city City
     * @param string|null $countryCode Country code
     * @param string|null $state State or province
     * @param string|null $postalCode Postal code
     */
    public function __construct(
        public readonly ?string $companyName = null,
        public readonly ?string $attention = null,
        public readonly ?string $phone = null,
        public readonly ?string $streetAddress = null,
        public readonly ?string $streetAddress2 = null,
        public readonly ?string $city = null,
        public readonly ?string $countryCode = null,
        public readonly ?string $state = null,
        public readonly ?string $postalCode = null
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
            companyName: $data['companyName'] ?? null,
            attention: $data['attention'] ?? null,
            phone: $data['phone'] ?? null,
            streetAddress: $data['streetAddress'] ?? null,
            streetAddress2: $data['streetAddress2'] ?? null,
            city: $data['city'] ?? null,
            countryCode: $data['countryCode'] ?? null,
            state: $data['state'] ?? null,
            postalCode: $data['postalCode'] ?? null
        );
    }
}
