<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\CancelResponse;
use Tigusigalpa\ShipTime\DTOs\OrderRequest;
use Tigusigalpa\ShipTime\DTOs\OrderResponse;
use Tigusigalpa\ShipTime\DTOs\PagedResponse;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for managing orders
 */
class OrdersService extends BaseService
{
    /**
     * Retrieve a paginated list of orders
     *
     * @param int $page Page number (zero-indexed)
     * @param int $size Number of orders per page (1-100)
     * @param string|null $status Filter by order status
     * @param string|null $orderDate Filter by order date (yyyy-MM-dd)
     * @return PagedResponse
     * @throws ShipTimeException
     */
    public function getOrders(
        int $page = 0,
        int $size = 10,
        ?string $status = null,
        ?string $orderDate = null
    ): PagedResponse {
        $query = [
            'page' => $page,
            'size' => $size,
        ];

        if ($status !== null) {
            $query['status'] = $status;
        }

        if ($orderDate !== null) {
            $query['orderDate'] = $orderDate;
        }

        $response = $this->get('/orders', $query);

        return PagedResponse::fromArray($response);
    }

    /**
     * Create an order with preliminary shipment information
     *
     * @param OrderRequest $order
     * @return OrderResponse
     * @throws ShipTimeException
     */
    public function createOrder(OrderRequest $order): OrderResponse
    {
        $response = $this->post('/orders/', $order->toArray());

        return OrderResponse::fromArray($response);
    }

    /**
     * Cancel an order by ID
     *
     * @param int $orderId
     * @return CancelResponse
     * @throws ShipTimeException
     */
    public function cancelOrder(int $orderId): CancelResponse
    {
        $response = $this->delete("/orders/{$orderId}");

        return CancelResponse::fromArray($response);
    }
}
