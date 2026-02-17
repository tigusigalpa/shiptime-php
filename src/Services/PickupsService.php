<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\AvailablePickupsResponse;
use Tigusigalpa\ShipTime\DTOs\PagedResponse;
use Tigusigalpa\ShipTime\DTOs\PickupModel;
use Tigusigalpa\ShipTime\DTOs\PickupRequest;
use Tigusigalpa\ShipTime\DTOs\PickupResponse;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for managing pickups
 */
class PickupsService extends BaseService
{
    /**
     * List current pickups
     *
     * @param int $page Page number
     * @param int $size Number of pickups per page
     * @return PagedResponse
     * @throws ShipTimeException
     */
    public function getPickups(int $page = 0, int $size = 10): PagedResponse
    {
        $query = [
            'page' => $page,
            'size' => $size,
        ];

        $response = $this->get('/pickups', $query);

        return PagedResponse::fromArray($response);
    }

    /**
     * Schedule a pickup
     *
     * @param PickupRequest $request
     * @return PickupModel
     * @throws ShipTimeException
     */
    public function schedulePickup(PickupRequest $request): PickupModel
    {
        $response = $this->post('/pickups/', $request->toArray());

        return PickupModel::fromArray($response);
    }

    /**
     * Cancel a pickup by ID
     *
     * @param string $pickupId
     * @return PickupResponse
     * @throws ShipTimeException
     */
    public function cancelPickup(string $pickupId): PickupResponse
    {
        $response = $this->delete("/pickups/{$pickupId}/");

        return PickupResponse::fromArray($response);
    }

    /**
     * Find available pickup(s) for a shipment
     *
     * @param int $shipmentId
     * @return AvailablePickupsResponse
     * @throws ShipTimeException
     */
    public function getAvailablePickupsForShipment(int $shipmentId): AvailablePickupsResponse
    {
        $response = $this->get("/pickups/available-for-shipment/{$shipmentId}");

        return AvailablePickupsResponse::fromArray($response);
    }

    /**
     * Remove a shipment from pickup
     *
     * @param int $shipmentId
     * @return void
     * @throws ShipTimeException
     */
    public function removeShipmentFromPickup(int $shipmentId): void
    {
        $this->delete("/pickups/remove-shipment/{$shipmentId}");
    }
}
