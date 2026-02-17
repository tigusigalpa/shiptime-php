<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\InsuranceType;
use Tigusigalpa\ShipTime\Enums\PackageType;
use Tigusigalpa\ShipTime\Enums\UnitOfMeasurement;

/**
 * Represents a rate request
 */
class RateRequest
{
    /**
     * @param Address $from Origin address
     * @param Address $to Destination address
     * @param PackageType $packageType Packaging type
     * @param array<LineItem> $lineItems Collection of shipment items
     * @param UnitOfMeasurement $unitOfMeasurement Units of measurement
     * @param string $shipDate Shipment date (Format: yyyy-MM-dd)
     * @param array<string>|null $serviceOptions Service options
     * @param InsuranceType|null $insuranceType Insurance type
     * @param CustomsInvoice|null $customsInvoice Customs invoice for international shipments
     * @param int|null $waitTimeLimit Maximum wait time in seconds (5-30)
     */
    public function __construct(
        public readonly Address $from,
        public readonly Address $to,
        public readonly PackageType $packageType,
        public readonly array $lineItems,
        public readonly UnitOfMeasurement $unitOfMeasurement,
        public readonly string $shipDate,
        public readonly ?array $serviceOptions = null,
        public readonly ?InsuranceType $insuranceType = null,
        public readonly ?CustomsInvoice $customsInvoice = null,
        public readonly ?int $waitTimeLimit = null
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
            'from' => $this->from->toArray(),
            'to' => $this->to->toArray(),
            'packageType' => $this->packageType->value,
            'lineItems' => array_map(fn(LineItem $item) => $item->toArray(), $this->lineItems),
            'unitOfMeasurement' => $this->unitOfMeasurement->value,
            'shipDate' => $this->shipDate,
        ];

        if ($this->serviceOptions !== null) {
            $data['serviceOptions'] = $this->serviceOptions;
        }
        if ($this->insuranceType !== null) {
            $data['insuranceType'] = $this->insuranceType->value;
        }
        if ($this->customsInvoice !== null) {
            $data['customsInvoice'] = $this->customsInvoice->toArray();
        }
        if ($this->waitTimeLimit !== null) {
            $data['waitTimeLimit'] = $this->waitTimeLimit;
        }

        return $data;
    }
}
