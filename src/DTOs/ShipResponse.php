<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a response from creating a shipment
 */
class ShipResponse
{
    /**
     * @param int|null $shipId Shipment ID
     * @param array<string>|null $trackingNumbers List of tracking numbers
     * @param string|null $labelUrl Label URL
     * @param string|null $invoiceUrl Invoice URL
     * @param string|null $carrierTrackingUrl Carrier tracking URL
     * @param string|null $pickupConfirmation Pickup confirmation
     * @param array<string>|null $messages Messages
     */
    public function __construct(
        public readonly ?int $shipId = null,
        public readonly ?array $trackingNumbers = null,
        public readonly ?string $labelUrl = null,
        public readonly ?string $invoiceUrl = null,
        public readonly ?string $carrierTrackingUrl = null,
        public readonly ?string $pickupConfirmation = null,
        public readonly ?array $messages = null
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
            shipId: $data['shipId'] ?? null,
            trackingNumbers: $data['trackingNumbers'] ?? null,
            labelUrl: $data['labelUrl'] ?? null,
            invoiceUrl: $data['invoiceUrl'] ?? null,
            carrierTrackingUrl: $data['carrierTrackingUrl'] ?? null,
            pickupConfirmation: $data['pickupConfirmation'] ?? null,
            messages: $data['messages'] ?? null
        );
    }
}
