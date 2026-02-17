<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a shipping destination address
 */
class ShipTo
{
    /**
     * @param string $streetAddress Street address line 1
     * @param string $city City
     * @param string $state State or province
     * @param string $postalCode Postal code
     * @param string $countryCode Country code
     * @param string|null $streetAddress2 Street address line 2
     * @param string|null $phone Phone number
     * @param string|null $email Email address
     * @param bool|null $residential Is residential address
     * @param string|null $companyName Company name
     * @param string|null $attention Attention/recipient name
     */
    public function __construct(
        public readonly string $streetAddress,
        public readonly string $city,
        public readonly string $state,
        public readonly string $postalCode,
        public readonly string $countryCode,
        public readonly ?string $streetAddress2 = null,
        public readonly ?string $phone = null,
        public readonly ?string $email = null,
        public readonly ?bool $residential = null,
        public readonly ?string $companyName = null,
        public readonly ?string $attention = null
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
            streetAddress: $data['streetAddress'],
            city: $data['city'],
            state: $data['state'],
            postalCode: $data['postalCode'],
            countryCode: $data['countryCode'],
            streetAddress2: $data['streetAddress2'] ?? null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            residential: $data['residential'] ?? null,
            companyName: $data['companyName'] ?? null,
            attention: $data['attention'] ?? null
        );
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'streetAddress' => $this->streetAddress,
            'city' => $this->city,
            'state' => $this->state,
            'postalCode' => $this->postalCode,
            'countryCode' => $this->countryCode,
        ];

        if ($this->streetAddress2 !== null) {
            $data['streetAddress2'] = $this->streetAddress2;
        }
        if ($this->phone !== null) {
            $data['phone'] = $this->phone;
        }
        if ($this->email !== null) {
            $data['email'] = $this->email;
        }
        if ($this->residential !== null) {
            $data['residential'] = $this->residential;
        }
        if ($this->companyName !== null) {
            $data['companyName'] = $this->companyName;
        }
        if ($this->attention !== null) {
            $data['attention'] = $this->attention;
        }

        return $data;
    }
}
