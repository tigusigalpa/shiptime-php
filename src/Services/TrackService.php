<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\TrackResponse;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for tracking shipments
 */
class TrackService extends BaseService
{
    /**
     * Track a shipment by ID
     *
     * @param int $shipmentId
     * @param bool $includeTime Include event time
     * @return TrackResponse
     * @throws ShipTimeException
     */
    public function track(int $shipmentId, bool $includeTime = false): TrackResponse
    {
        $query = [
            'includeTime' => $includeTime,
        ];

        $response = $this->get("/track/{$shipmentId}", $query);

        return TrackResponse::fromArray($response);
    }
}
