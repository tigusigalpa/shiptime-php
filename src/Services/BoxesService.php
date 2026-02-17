<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\BoxResponse;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for managing boxes
 */
class BoxesService extends BaseService
{
    /**
     * List all boxes of the customer
     *
     * @return array<BoxResponse>
     * @throws ShipTimeException
     */
    public function getBoxes(): array
    {
        $response = $this->get('/boxes');

        if (!isset($response[0])) {
            return [];
        }

        return array_map(
            fn(array $box) => BoxResponse::fromArray($box),
            $response
        );
    }
}
