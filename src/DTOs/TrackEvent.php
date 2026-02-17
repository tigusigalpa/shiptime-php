<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\ShipmentStatus;

/**
 * Represents a tracking event
 */
class TrackEvent
{
    /**
     * @param ShipmentStatus|null $status Status
     * @param string|null $location Location
     * @param string|null $name Name
     * @param string|null $timestamp Date
     * @param string|null $time Time
     */
    public function __construct(
        public readonly ?ShipmentStatus $status = null,
        public readonly ?string $location = null,
        public readonly ?string $name = null,
        public readonly ?string $timestamp = null,
        public readonly ?string $time = null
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
            status: isset($data['status']) ? ShipmentStatus::from($data['status']) : null,
            location: $data['location'] ?? null,
            name: $data['name'] ?? null,
            timestamp: $data['timestamp'] ?? null,
            time: $data['time'] ?? null
        );
    }
}
