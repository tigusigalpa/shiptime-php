<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a carrier service option
 */
class CarrierServiceOption
{
    /**
     * @param string $serviceId Service ID
     * @param string $serviceName Service name
     * @param int $carrierId Carrier ID
     * @param string $carrierName Carrier name
     */
    public function __construct(
        public readonly string $serviceId,
        public readonly string $serviceName,
        public readonly int $carrierId,
        public readonly string $carrierName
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
            serviceId: $data['serviceId'],
            serviceName: $data['serviceName'],
            carrierId: $data['carrierId'],
            carrierName: $data['carrierName']
        );
    }
}
