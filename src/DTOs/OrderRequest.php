<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a request to create an order
 */
class OrderRequest
{
    /**
     * @param string $orderNumber Order number from customer's system
     * @param ShipTo $shipTo Shipping address information
     * @param string|null $orderDate Date when the order was placed
     * @param string|null $unitOfMeasurement Unit of measurement (IMPERIAL or METRIC)
     * @param array<Package>|null $packages List of packages
     * @param Metadata|null $metadata Additional metadata
     * @param array<string>|null $serviceOptions Service options
     */
    public function __construct(
        public readonly string $orderNumber,
        public readonly ShipTo $shipTo,
        public readonly ?string $orderDate = null,
        public readonly ?string $unitOfMeasurement = null,
        public readonly ?array $packages = null,
        public readonly ?Metadata $metadata = null,
        public readonly ?array $serviceOptions = null
    ) {
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'orderNumber' => $this->orderNumber,
            'shipTo' => $this->shipTo->toArray(),
        ];

        if ($this->orderDate !== null) {
            $data['orderDate'] = $this->orderDate;
        }
        if ($this->unitOfMeasurement !== null) {
            $data['unitOfMeasurement'] = $this->unitOfMeasurement;
        }
        if ($this->packages !== null) {
            $data['packages'] = array_map(fn(Package $pkg) => $pkg->toArray(), $this->packages);
        }
        if ($this->metadata !== null) {
            $data['metadata'] = $this->metadata->toArray();
        }
        if ($this->serviceOptions !== null) {
            $data['serviceOptions'] = $this->serviceOptions;
        }

        return $data;
    }
}
