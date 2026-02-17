<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\RateRequest;
use Tigusigalpa\ShipTime\DTOs\RateResponse;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for getting shipping rates
 */
class RatesService extends BaseService
{
    /**
     * Get shipping rates
     *
     * @param RateRequest $request
     * @return RateResponse
     * @throws ShipTimeException
     */
    public function getRates(RateRequest $request): RateResponse
    {
        $response = $this->post('/rates/', $request->toArray());

        return RateResponse::fromArray($response);
    }
}
