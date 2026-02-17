<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\CancelResponse;
use Tigusigalpa\ShipTime\DTOs\PagedResponse;
use Tigusigalpa\ShipTime\DTOs\ShipmentDetailResponse;
use Tigusigalpa\ShipTime\DTOs\ShipRequest;
use Tigusigalpa\ShipTime\DTOs\ShipResponse;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for managing shipments
 */
class ShipmentsService extends BaseService
{
    /**
     * Retrieve a paginated list of shipments
     *
     * @param int $page Page number (zero-indexed)
     * @param int $size Number of shipments per page
     * @param string|null $shipDate Filter by ship date (yyyy-MM-dd)
     * @return PagedResponse
     * @throws ShipTimeException
     */
    public function getShipments(
        int $page = 0,
        int $size = 10,
        ?string $shipDate = null
    ): PagedResponse {
        $query = [
            'page' => $page,
            'size' => $size,
        ];

        if ($shipDate !== null) {
            $query['shipDate'] = $shipDate;
        }

        $response = $this->get('/shipments', $query);

        return PagedResponse::fromArray($response);
    }

    /**
     * Create a shipment (this will charge the account)
     *
     * @param ShipRequest $request
     * @return ShipResponse
     * @throws ShipTimeException
     */
    public function createShipment(ShipRequest $request): ShipResponse
    {
        $response = $this->post('/shipments/', $request->toArray());

        return ShipResponse::fromArray($response);
    }

    /**
     * Retrieve a shipment by ID
     *
     * @param int $shipmentId
     * @return ShipmentDetailResponse
     * @throws ShipTimeException
     */
    public function getShipment(int $shipmentId): ShipmentDetailResponse
    {
        $response = $this->get("/shipments/{$shipmentId}");

        return ShipmentDetailResponse::fromArray($response);
    }

    /**
     * Cancel a shipment by ID
     *
     * @param int $shipmentId
     * @return CancelResponse
     * @throws ShipTimeException
     */
    public function cancelShipment(int $shipmentId): CancelResponse
    {
        $response = $this->delete("/shipments/{$shipmentId}");

        return CancelResponse::fromArray($response);
    }

    /**
     * Get shipping label for a shipment (PDF)
     *
     * @param int $shipmentId
     * @return string Binary PDF content
     * @throws ShipTimeException
     */
    public function getLabel(int $shipmentId): string
    {
        return $this->getRaw("/shipments/{$shipmentId}/label");
    }

    /**
     * Get customs invoice for an international shipment (PDF)
     *
     * @param int $shipmentId
     * @return string Binary PDF content
     * @throws ShipTimeException
     */
    public function getCustomsInvoice(int $shipmentId): string
    {
        return $this->getRaw("/shipments/{$shipmentId}/customs");
    }
}
