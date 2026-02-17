<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents an address
 */
class Address
{
    /**
     * @param string $companyName Company name (max 40 characters)
     * @param string $streetAddress Street address (max 50 characters)
     * @param string $city City (max 40 characters)
     * @param string $countryCode Country code
     * @param string $state State or province
     * @param string $postalCode Postal code (max 10 characters)
     * @param string $attention Recipient's name (2-40 characters)
     * @param string $phone Phone number (10-15 characters)
     * @param string|null $streetAddress2 Street address line 2 (max 35 characters)
     * @param string|null $email Email address (max 40 characters)
     * @param string|null $instructions Special instructions (max 60 characters)
     * @param bool|null $residential Is residential address
     * @param bool|null $notify Notify recipient
     */
    public function __construct(
        public readonly string $companyName,
        public readonly string $streetAddress,
        public readonly string $city,
        public readonly string $countryCode,
        public readonly string $state,
        public readonly string $postalCode,
        public readonly string $attention,
        public readonly string $phone,
        public readonly ?string $streetAddress2 = null,
        public readonly ?string $email = null,
        public readonly ?string $instructions = null,
        public readonly ?bool $residential = null,
        public readonly ?bool $notify = null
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
            companyName: $data['companyName'],
            streetAddress: $data['streetAddress'],
            city: $data['city'],
            countryCode: $data['countryCode'],
            state: $data['state'],
            postalCode: $data['postalCode'],
            attention: $data['attention'],
            phone: $data['phone'],
            streetAddress2: $data['streetAddress2'] ?? null,
            email: $data['email'] ?? null,
            instructions: $data['instructions'] ?? null,
            residential: $data['residential'] ?? null,
            notify: $data['notify'] ?? null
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
            'companyName' => $this->companyName,
            'streetAddress' => $this->streetAddress,
            'city' => $this->city,
            'countryCode' => $this->countryCode,
            'state' => $this->state,
            'postalCode' => $this->postalCode,
            'attention' => $this->attention,
            'phone' => $this->phone,
        ];

        if ($this->streetAddress2 !== null) {
            $data['streetAddress2'] = $this->streetAddress2;
        }
        if ($this->email !== null) {
            $data['email'] = $this->email;
        }
        if ($this->instructions !== null) {
            $data['instructions'] = $this->instructions;
        }
        if ($this->residential !== null) {
            $data['residential'] = $this->residential;
        }
        if ($this->notify !== null) {
            $data['notify'] = $this->notify;
        }

        return $data;
    }
}
