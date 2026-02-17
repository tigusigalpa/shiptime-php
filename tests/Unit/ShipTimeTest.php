<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tigusigalpa\ShipTime\Services\AccountsService;
use Tigusigalpa\ShipTime\Services\BoxesService;
use Tigusigalpa\ShipTime\Services\LocationService;
use Tigusigalpa\ShipTime\Services\OrdersService;
use Tigusigalpa\ShipTime\Services\PickupsService;
use Tigusigalpa\ShipTime\Services\RatesService;
use Tigusigalpa\ShipTime\Services\ShipmentsService;
use Tigusigalpa\ShipTime\Services\TrackService;
use Tigusigalpa\ShipTime\ShipTime;

class ShipTimeTest extends TestCase
{
    private ShipTime $client;

    protected function setUp(): void
    {
        $this->client = new ShipTime(
            apiKey: 'test_key',
            apiSecret: 'test_secret'
        );
    }

    public function test_can_create_client(): void
    {
        $this->assertInstanceOf(ShipTime::class, $this->client);
    }

    public function test_can_get_orders_service(): void
    {
        $service = $this->client->orders();
        $this->assertInstanceOf(OrdersService::class, $service);
    }

    public function test_can_get_shipments_service(): void
    {
        $service = $this->client->shipments();
        $this->assertInstanceOf(ShipmentsService::class, $service);
    }

    public function test_can_get_rates_service(): void
    {
        $service = $this->client->rates();
        $this->assertInstanceOf(RatesService::class, $service);
    }

    public function test_can_get_track_service(): void
    {
        $service = $this->client->track();
        $this->assertInstanceOf(TrackService::class, $service);
    }

    public function test_can_get_pickups_service(): void
    {
        $service = $this->client->pickups();
        $this->assertInstanceOf(PickupsService::class, $service);
    }

    public function test_can_get_boxes_service(): void
    {
        $service = $this->client->boxes();
        $this->assertInstanceOf(BoxesService::class, $service);
    }

    public function test_can_get_accounts_service(): void
    {
        $service = $this->client->accounts();
        $this->assertInstanceOf(AccountsService::class, $service);
    }

    public function test_can_get_location_service(): void
    {
        $service = $this->client->location();
        $this->assertInstanceOf(LocationService::class, $service);
    }
}
