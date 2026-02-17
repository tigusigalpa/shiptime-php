<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use Tigusigalpa\ShipTime\DTOs\LocationModel;
use Tigusigalpa\ShipTime\Enums\CountryCode;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;

/**
 * Service for location lookup
 */
class LocationService extends BaseService
{
    /**
     * Lookup location for country and postal code
     *
     * @param CountryCode $countryCode Two character country code (US or CA)
     * @param string $postalCode Postal code
     * @return LocationModel
     * @throws ShipTimeException
     */
    public function lookup(CountryCode $countryCode, string $postalCode): LocationModel
    {
        $response = $this->get("/location/country/{$countryCode->value}/zip/{$postalCode}");

        return LocationModel::fromArray($response);
    }
}
