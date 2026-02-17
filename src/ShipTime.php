<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime;

use GuzzleHttp\Client as HttpClient;
use Tigusigalpa\ShipTime\Services\AccountsService;
use Tigusigalpa\ShipTime\Services\BoxesService;
use Tigusigalpa\ShipTime\Services\LocationService;
use Tigusigalpa\ShipTime\Services\OrdersService;
use Tigusigalpa\ShipTime\Services\PickupsService;
use Tigusigalpa\ShipTime\Services\RatesService;
use Tigusigalpa\ShipTime\Services\ShipmentsService;
use Tigusigalpa\ShipTime\Services\TrackService;

/**
 * Main ShipTime API client
 */
class ShipTime
{
    private readonly HttpClient $httpClient;

    /**
     * @param string $apiKey API key
     * @param string $apiSecret API secret
     * @param string $baseUrl Base URL for the API
     * @param HttpClient|null $httpClient Optional custom HTTP client
     */
    public function __construct(
        private readonly string $apiKey,
        private readonly string $apiSecret,
        private readonly string $baseUrl = 'https://restapi.shiptime.com/rest',
        ?HttpClient $httpClient = null
    ) {
        $this->httpClient = $httpClient ?? new HttpClient([
            'base_uri' => $this->baseUrl,
            'auth' => [$this->apiKey, $this->apiSecret],
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
            'http_errors' => true,
        ]);
    }

    /**
     * Get the Orders service
     *
     * @return OrdersService
     */
    public function orders(): OrdersService
    {
        return new OrdersService($this->httpClient);
    }

    /**
     * Get the Shipments service
     *
     * @return ShipmentsService
     */
    public function shipments(): ShipmentsService
    {
        return new ShipmentsService($this->httpClient);
    }

    /**
     * Get the Rates service
     *
     * @return RatesService
     */
    public function rates(): RatesService
    {
        return new RatesService($this->httpClient);
    }

    /**
     * Get the Track service
     *
     * @return TrackService
     */
    public function track(): TrackService
    {
        return new TrackService($this->httpClient);
    }

    /**
     * Get the Pickups service
     *
     * @return PickupsService
     */
    public function pickups(): PickupsService
    {
        return new PickupsService($this->httpClient);
    }

    /**
     * Get the Boxes service
     *
     * @return BoxesService
     */
    public function boxes(): BoxesService
    {
        return new BoxesService($this->httpClient);
    }

    /**
     * Get the Accounts service
     *
     * @return AccountsService
     */
    public function accounts(): AccountsService
    {
        return new AccountsService($this->httpClient);
    }

    /**
     * Get the Location service
     *
     * @return LocationService
     */
    public function location(): LocationService
    {
        return new LocationService($this->httpClient);
    }
}
