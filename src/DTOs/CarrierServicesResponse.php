<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents carrier services response
 */
class CarrierServicesResponse
{
    /**
     * @param bool|null $success Success status
     * @param array<string>|null $messages Messages
     * @param array<CarrierServiceOption>|null $carrierServices Carrier services
     */
    public function __construct(
        public readonly ?bool $success = null,
        public readonly ?array $messages = null,
        public readonly ?array $carrierServices = null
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
        $carrierServices = null;
        if (isset($data['carrierServices'])) {
            $carrierServices = array_map(
                fn(array $service) => CarrierServiceOption::fromArray($service),
                $data['carrierServices']
            );
        }

        return new self(
            success: $data['success'] ?? null,
            messages: $data['messages'] ?? null,
            carrierServices: $carrierServices
        );
    }
}
