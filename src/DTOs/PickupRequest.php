<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a pickup request
 */
class PickupRequest
{
    /**
     * @param int $shipId Shipment ID
     * @param PickupDetail $pickupDetail Pickup details
     */
    public function __construct(
        public readonly int $shipId,
        public readonly PickupDetail $pickupDetail
    ) {
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'shipId' => $this->shipId,
            'pickupDetail' => $this->pickupDetail->toArray(),
        ];
    }
}
