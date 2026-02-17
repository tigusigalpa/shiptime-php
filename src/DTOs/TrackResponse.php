<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a tracking response
 */
class TrackResponse
{
    /**
     * @param TrackDetail|null $trackingRecord Tracking record
     */
    public function __construct(
        public readonly ?TrackDetail $trackingRecord = null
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
            trackingRecord: isset($data['trackingRecord']) ? TrackDetail::fromArray($data['trackingRecord']) : null
        );
    }
}
