<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a request to create a shipment
 */
class ShipRequest
{
    /**
     * @param RateRequest|null $rateRequest Rate request with shipment parameters
     * @param string|null $carrierId Carrier ID
     * @param string|null $serviceId Service ID
     * @param string|null $quoteId Quote ID from rating response
     * @param PickupDetail|null $pickupDetail Pickup details
     * @param string|null $ref1 Reference 1
     * @param string|null $ref2 Reference 2
     */
    public function __construct(
        public readonly ?RateRequest $rateRequest = null,
        public readonly ?string $carrierId = null,
        public readonly ?string $serviceId = null,
        public readonly ?string $quoteId = null,
        public readonly ?PickupDetail $pickupDetail = null,
        public readonly ?string $ref1 = null,
        public readonly ?string $ref2 = null
    ) {
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->rateRequest !== null) {
            $data['rateRequest'] = $this->rateRequest->toArray();
        }
        if ($this->carrierId !== null) {
            $data['carrierId'] = $this->carrierId;
        }
        if ($this->serviceId !== null) {
            $data['serviceId'] = $this->serviceId;
        }
        if ($this->quoteId !== null) {
            $data['quoteId'] = $this->quoteId;
        }
        if ($this->pickupDetail !== null) {
            $data['pickupDetail'] = $this->pickupDetail->toArray();
        }
        if ($this->ref1 !== null) {
            $data['ref1'] = $this->ref1;
        }
        if ($this->ref2 !== null) {
            $data['ref2'] = $this->ref2;
        }

        return $data;
    }
}
