<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents available pickups response
 */
class AvailablePickupsResponse
{
    /**
     * @param PickupModel|null $pickup Pickup details
     * @param array<string>|null $messages Messages
     */
    public function __construct(
        public readonly ?PickupModel $pickup = null,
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
            pickup: isset($data['pickup']) ? PickupModel::fromArray($data['pickup']) : null,
            messages: $data['messages'] ?? null
        );
    }
}
