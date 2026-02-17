<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\PickupLocation;

/**
 * Represents pickup details
 */
class PickupDetail
{
    /**
     * @param PickupLocation $location Location of pickup
     * @param string $pickupDate Pickup date (Format: yyyy-MM-dd)
     * @param string $readyTime Ready time (Format: HH:mm)
     * @param string $closeTime Close time (Format: HH:mm)
     * @param string|null $otherLocation Other location (max 40 characters)
     * @param MoneyAmount|null $pickupTip Tip for pickup
     */
    public function __construct(
        public readonly PickupLocation $location,
        public readonly string $pickupDate,
        public readonly string $readyTime,
        public readonly string $closeTime,
        public readonly ?string $otherLocation = null,
        public readonly ?MoneyAmount $pickupTip = null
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
            location: PickupLocation::from($data['location']),
            pickupDate: $data['pickupDate'],
            readyTime: $data['readyTime'],
            closeTime: $data['closeTime'],
            otherLocation: $data['otherLocation'] ?? null,
            pickupTip: isset($data['pickupTip']) ? MoneyAmount::fromArray($data['pickupTip']) : null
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
            'location' => $this->location->value,
            'pickupDate' => $this->pickupDate,
            'readyTime' => $this->readyTime,
            'closeTime' => $this->closeTime,
        ];

        if ($this->otherLocation !== null) {
            $data['otherLocation'] = $this->otherLocation;
        }
        if ($this->pickupTip !== null) {
            $data['pickupTip'] = $this->pickupTip->toArray();
        }

        return $data;
    }
}
