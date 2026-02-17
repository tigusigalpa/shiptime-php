<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\ShipmentStatus;

/**
 * Represents tracking details
 */
class TrackDetail
{
    /**
     * @param array<TrackEvent>|null $history Tracking history
     * @param ShipmentStatus|null $currentStatus Current status
     * @param ProofOfDelivery|null $podInfo Proof of delivery info
     */
    public function __construct(
        public readonly ?array $history = null,
        public readonly ?ShipmentStatus $currentStatus = null,
        public readonly ?ProofOfDelivery $podInfo = null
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
        $history = null;
        if (isset($data['history'])) {
            $history = array_map(fn(array $event) => TrackEvent::fromArray($event), $data['history']);
        }

        return new self(
            history: $history,
            currentStatus: isset($data['currentStatus']) ? ShipmentStatus::from($data['currentStatus']) : null,
            podInfo: isset($data['podInfo']) ? ProofOfDelivery::fromArray($data['podInfo']) : null
        );
    }
}
