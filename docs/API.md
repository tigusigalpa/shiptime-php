# API Documentation

Complete reference for all ShipTime PHP client methods.

## Table of Contents

- [Client Initialization](#client-initialization)
- [Orders Service](#orders-service)
- [Rates Service](#rates-service)
- [Shipments Service](#shipments-service)
- [Track Service](#track-service)
- [Pickups Service](#pickups-service)
- [Boxes Service](#boxes-service)
- [Accounts Service](#accounts-service)
- [Location Service](#location-service)
- [DTOs](#dtos)
- [Enums](#enums)
- [Exceptions](#exceptions)

## Client Initialization

### `ShipTime::__construct()`

```php
public function __construct(
    string $apiKey,
    string $apiSecret,
    string $baseUrl = 'https://restapi.shiptime.com/rest',
    ?HttpClient $httpClient = null
)
```

**Parameters:**
- `$apiKey` - Your ShipTime API key
- `$apiSecret` - Your ShipTime API secret
- `$baseUrl` - API base URL (optional)
- `$httpClient` - Custom Guzzle HTTP client (optional)

## Orders Service

Access via `$shiptime->orders()`

### `getOrders()`

Retrieve a paginated list of orders.

```php
public function getOrders(
    int $page = 0,
    int $size = 10,
    ?string $status = null,
    ?string $orderDate = null
): PagedResponse
```

**Parameters:**
- `$page` - Page number (zero-indexed)
- `$size` - Items per page (1-100)
- `$status` - Filter by status (PENDING, CANCELLED, IN_TRANSIT, DELIVERED)
- `$orderDate` - Filter by date (yyyy-MM-dd)

**Returns:** `PagedResponse`

**Throws:** `ShipTimeException`

### `createOrder()`

Create a new order.

```php
public function createOrder(OrderRequest $order): OrderResponse
```

**Parameters:**
- `$order` - Order request object

**Returns:** `OrderResponse`

**Throws:** `ShipTimeException`

### `cancelOrder()`

Cancel an order by ID.

```php
public function cancelOrder(int $orderId): CancelResponse
```

**Parameters:**
- `$orderId` - Order ID to cancel

**Returns:** `CancelResponse`

**Throws:** `ShipTimeException`

## Rates Service

Access via `$shiptime->rates()`

### `getRates()`

Get shipping rates.

```php
public function getRates(RateRequest $request): RateResponse
```

**Parameters:**
- `$request` - Rate request object

**Returns:** `RateResponse` containing available rates

**Throws:** `ShipTimeException`

## Shipments Service

Access via `$shiptime->shipments()`

### `getShipments()`

Retrieve paginated list of shipments.

```php
public function getShipments(
    int $page = 0,
    int $size = 10,
    ?string $shipDate = null
): PagedResponse
```

### `createShipment()`

Create a new shipment (charges the account).

```php
public function createShipment(ShipRequest $request): ShipResponse
```

### `getShipment()`

Get shipment details by ID.

```php
public function getShipment(int $shipmentId): ShipmentDetailResponse
```

### `cancelShipment()`

Cancel a shipment.

```php
public function cancelShipment(int $shipmentId): CancelResponse
```

### `getLabel()`

Download shipping label as PDF.

```php
public function getLabel(int $shipmentId): string
```

**Returns:** Binary PDF content

### `getCustomsInvoice()`

Download customs invoice as PDF.

```php
public function getCustomsInvoice(int $shipmentId): string
```

**Returns:** Binary PDF content

## Track Service

Access via `$shiptime->track()`

### `track()`

Track a shipment.

```php
public function track(int $shipmentId, bool $includeTime = false): TrackResponse
```

**Parameters:**
- `$shipmentId` - Shipment ID to track
- `$includeTime` - Include event times

**Returns:** `TrackResponse`

## Pickups Service

Access via `$shiptime->pickups()`

### `getPickups()`

List current pickups.

```php
public function getPickups(int $page = 0, int $size = 10): PagedResponse
```

### `schedulePickup()`

Schedule a new pickup.

```php
public function schedulePickup(PickupRequest $request): PickupModel
```

### `cancelPickup()`

Cancel a pickup.

```php
public function cancelPickup(string $pickupId): PickupResponse
```

### `getAvailablePickupsForShipment()`

Find available pickups for a shipment.

```php
public function getAvailablePickupsForShipment(int $shipmentId): AvailablePickupsResponse
```

### `removeShipmentFromPickup()`

Remove a shipment from pickup.

```php
public function removeShipmentFromPickup(int $shipmentId): void
```

## Boxes Service

Access via `$shiptime->boxes()`

### `getBoxes()`

List all available boxes.

```php
public function getBoxes(): array<BoxResponse>
```

## Accounts Service

Access via `$shiptime->accounts()`

### `getAvailableServices()`

List available carrier services.

```php
public function getAvailableServices(): CarrierServicesResponse
```

## Location Service

Access via `$shiptime->location()`

### `lookup()`

Lookup location by postal code.

```php
public function lookup(CountryCode $countryCode, string $postalCode): LocationModel
```

## DTOs

All DTOs support:
- `fromArray(array $data): self` - Create from array
- `toArray(): array` - Convert to array (for request DTOs)

### Key DTOs

- `Address` - Address information
- `OrderRequest` - Order creation request
- `RateRequest` - Rate request
- `ShipRequest` - Shipment creation request
- `PickupRequest` - Pickup scheduling request
- `LineItem` - Package/item details
- `CustomsInvoice` - Customs information
- `MoneyAmount` - Currency and amount

## Enums

All enums are backed by string values:

- `PackageType` - PACKAGE, LETTER, PAK, MY_ENVELOPE, PALLET
- `UnitOfMeasurement` - IMPERIAL, METRIC
- `Currency` - USD, CAD
- `InsuranceType` - SHIPTIME, CARRIER
- `ShipmentStatus` - PENDING, MANIFESTED, IN_TRANSIT, DELIVERED, etc.
- `ReasonForExport` - COMMERCIAL, GIFT, SAMPLE, PERSONAL, RETURN_AND_REPAIR
- `DutiesPaidBy` - CONSIGNEE, SHIPPER
- `PickupLocation` - FRONT_DOOR, OFFICE, LOBBY, etc.
- `ServiceOption` - SIGNATURE, APPOINTMENT, SATURDAY_DELIVERY, etc.

## Exceptions

All exceptions extend `ShipTimeException`:

- `AuthenticationException` - 401 errors
- `ValidationException` - 400 errors
- `NotFoundException` - 404 errors
- `ForbiddenException` - 403 errors
- `ConflictException` - 409 errors
- `ServerErrorException` - 5xx errors

**Exception Properties:**
- `getMessage()` - Error message
- `getCode()` - HTTP status code
- `getPrevious()` - Original exception

## Error Handling Example

```php
try {
    $rates = $shiptime->rates()->getRates($request);
} catch (AuthenticationException $e) {
    // Handle authentication error
} catch (ValidationException $e) {
    // Handle validation error
} catch (ShipTimeException $e) {
    // Handle any other API error
}
```
