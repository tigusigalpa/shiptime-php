<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\InsuranceType;
use Tigusigalpa\ShipTime\Enums\PackageType;
use Tigusigalpa\ShipTime\Enums\ShipmentStatus;
use Tigusigalpa\ShipTime\Enums\UnitOfMeasurement;

/**
 * Represents detailed shipment information
 */
class ShipmentDetailResponse
{
    /**
     * @param int|null $shipId Shipment ID
     * @param array<string>|null $trackingNumbers Tracking numbers
     * @param string|null $labelUrl Label URL
     * @param string|null $invoiceUrl Invoice URL
     * @param string|null $carrierTrackingUrl Carrier tracking URL
     * @param string|null $pickupConfirmation Pickup confirmation
     * @param array<string>|null $messages Messages
     * @param string|null $creationDate Shipment creation timestamp
     * @param string|null $shipDate Shipment date
     * @param Address|null $from Origin address
     * @param Address|null $to Destination address
     * @param string|null $carrierId Carrier ID
     * @param string|null $carrierName Carrier name
     * @param string|null $serviceId Service ID
     * @param string|null $serviceName Service name
     * @param PackageType|null $packageType Package type
     * @param UnitOfMeasurement|null $units Units
     * @param ShipmentStatus|null $status Status
     * @param InsuranceType|null $insuranceType Insurance type
     * @param array<LineItem>|null $shipmentItems Shipment items
     * @param int|null $transitDays Transit days
     * @param int|null $transitDaysMax Transit days max
     * @param string|null $transitUnit Transit unit
     * @param string|null $ref1 Reference 1
     * @param string|null $ref2 Reference 2
     * @param ShipmentCharges|null $shipmentCharges Charges
     * @param string|null $placedByUser Placed by user
     */
    public function __construct(
        public readonly ?int $shipId = null,
        public readonly ?array $trackingNumbers = null,
        public readonly ?string $labelUrl = null,
        public readonly ?string $invoiceUrl = null,
        public readonly ?string $carrierTrackingUrl = null,
        public readonly ?string $pickupConfirmation = null,
        public readonly ?array $messages = null,
        public readonly ?string $creationDate = null,
        public readonly ?string $shipDate = null,
        public readonly ?Address $from = null,
        public readonly ?Address $to = null,
        public readonly ?string $carrierId = null,
        public readonly ?string $carrierName = null,
        public readonly ?string $serviceId = null,
        public readonly ?string $serviceName = null,
        public readonly ?PackageType $packageType = null,
        public readonly ?UnitOfMeasurement $units = null,
        public readonly ?ShipmentStatus $status = null,
        public readonly ?InsuranceType $insuranceType = null,
        public readonly ?array $shipmentItems = null,
        public readonly ?int $transitDays = null,
        public readonly ?int $transitDaysMax = null,
        public readonly ?string $transitUnit = null,
        public readonly ?string $ref1 = null,
        public readonly ?string $ref2 = null,
        public readonly ?ShipmentCharges $shipmentCharges = null,
        public readonly ?string $placedByUser = null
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
        $shipmentItems = null;
        if (isset($data['shipmentItems'])) {
            $shipmentItems = array_map(fn(array $item) => LineItem::fromArray($item), $data['shipmentItems']);
        }

        return new self(
            shipId: $data['shipId'] ?? null,
            trackingNumbers: $data['trackingNumbers'] ?? null,
            labelUrl: $data['labelUrl'] ?? null,
            invoiceUrl: $data['invoiceUrl'] ?? null,
            carrierTrackingUrl: $data['carrierTrackingUrl'] ?? null,
            pickupConfirmation: $data['pickupConfirmation'] ?? null,
            messages: $data['messages'] ?? null,
            creationDate: $data['creationDate'] ?? null,
            shipDate: $data['shipDate'] ?? null,
            from: isset($data['from']) ? Address::fromArray($data['from']) : null,
            to: isset($data['to']) ? Address::fromArray($data['to']) : null,
            carrierId: $data['carrierId'] ?? null,
            carrierName: $data['carrierName'] ?? null,
            serviceId: $data['serviceId'] ?? null,
            serviceName: $data['serviceName'] ?? null,
            packageType: isset($data['packageType']) ? PackageType::from($data['packageType']) : null,
            units: isset($data['units']) ? UnitOfMeasurement::from($data['units']) : null,
            status: isset($data['status']) ? ShipmentStatus::from($data['status']) : null,
            insuranceType: isset($data['insuranceType']) ? InsuranceType::from($data['insuranceType']) : null,
            shipmentItems: $shipmentItems,
            transitDays: $data['transitDays'] ?? null,
            transitDaysMax: $data['transitDaysMax'] ?? null,
            transitUnit: $data['transitUnit'] ?? null,
            ref1: $data['ref1'] ?? null,
            ref2: $data['ref2'] ?? null,
            shipmentCharges: isset($data['shipmentCharges']) ? ShipmentCharges::fromArray($data['shipmentCharges']) : null,
            placedByUser: $data['placedByUser'] ?? null
        );
    }
}
