<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\PickupStatus;

/**
 * Represents a pickup
 */
class PickupModel
{
    /**
     * @param int|null $id Pickup ID
     * @param string|null $confirmationNumber Pickup confirmation number
     * @param PickupStatus|null $pickupStatus Pickup status
     * @param int|null $carrierId Carrier ID
     * @param PickupAddress|null $pickupAddress Pickup address
     * @param PickupDetail|null $pickupDetail Pickup details
     * @param array<int>|null $shipments Shipment IDs
     */
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $confirmationNumber = null,
        public readonly ?PickupStatus $pickupStatus = null,
        public readonly ?int $carrierId = null,
        public readonly ?PickupAddress $pickupAddress = null,
        public readonly ?PickupDetail $pickupDetail = null,
        public readonly ?array $shipments = null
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
            id: $data['id'] ?? null,
            confirmationNumber: $data['confirmationNumber'] ?? null,
            pickupStatus: isset($data['pickupStatus']) ? PickupStatus::from($data['pickupStatus']) : null,
            carrierId: $data['carrierId'] ?? null,
            pickupAddress: isset($data['pickupAddress']) ? PickupAddress::fromArray($data['pickupAddress']) : null,
            pickupDetail: isset($data['pickupDetail']) ? PickupDetail::fromArray($data['pickupDetail']) : null,
            shipments: $data['shipments'] ?? null
        );
    }
}
