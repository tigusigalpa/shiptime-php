<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\CarrierServicesResponse;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for account information
 */
class AccountsService extends BaseService
{
    /**
     * List available services for the account
     *
     * @return CarrierServicesResponse
     * @throws ShipTimeException
     */
    public function getAvailableServices(): CarrierServicesResponse
    {
        $response = $this->get('/accounts/available-services');

        return CarrierServicesResponse::fromArray($response);
    }
}
