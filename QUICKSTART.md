# Quick Start Guide

Get started with ShipTime PHP in 5 minutes!

## 1. Install

```bash
composer require tigusigalpa/shiptime-php
```

## 2. Get API Credentials

Sign up at [https://app.shiptime.com](https://app.shiptime.com) and get your API key and secret.

## 3. Basic Example

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Tigusigalpa\ShipTime\ShipTime;
use Tigusigalpa\ShipTime\DTOs\Address;
use Tigusigalpa\ShipTime\DTOs\LineItem;
use Tigusigalpa\ShipTime\DTOs\RateRequest;
use Tigusigalpa\ShipTime\Enums\PackageType;
use Tigusigalpa\ShipTime\Enums\UnitOfMeasurement;

// Initialize client
$shiptime = new ShipTime(
    apiKey: 'your_api_key',
    apiSecret: 'your_api_secret'
);

// Create addresses
$from = new Address(
    companyName: 'My Company',
    streetAddress: '123 Main St',
    city: 'Los Angeles',
    countryCode: 'US',
    state: 'CA',
    postalCode: '90001',
    attention: 'John Doe',
    phone: '555-0001'
);

$to = new Address(
    companyName: 'Customer Co',
    streetAddress: '456 Oak Ave',
    city: 'New York',
    countryCode: 'US',
    state: 'NY',
    postalCode: '10001',
    attention: 'Jane Smith',
    phone: '555-0002'
);

// Create package details
$lineItem = new LineItem(
    length: 12.0,
    width: 8.0,
    height: 6.0,
    weight: 5.5
);

// Get rates
$rateRequest = new RateRequest(
    from: $from,
    to: $to,
    packageType: PackageType::PACKAGE,
    lineItems: [$lineItem],
    unitOfMeasurement: UnitOfMeasurement::IMPERIAL,
    shipDate: date('Y-m-d', strtotime('+1 day'))
);

try {
    $rates = $shiptime->rates()->getRates($rateRequest);
    
    foreach ($rates->availableRates as $quote) {
        echo "{$quote->carrierName} - {$quote->serviceName}: ";
        echo "{$quote->totalCharge->currency->value} ";
        echo number_format($quote->totalCharge->amount / 100, 2) . "\n";
    }
} catch (\Exception $e) {
    echo "Error: {$e->getMessage()}\n";
}
```

## 4. Laravel Integration

### Add to .env

```env
SHIPTIME_API_KEY=your_api_key
SHIPTIME_API_SECRET=your_api_secret
```

### Publish config (optional)

```bash
php artisan vendor:publish --tag=shiptime-config
```

### Use in controller

```php
use Tigusigalpa\ShipTime\ShipTime;

class ShippingController extends Controller
{
    public function __construct(private ShipTime $shiptime) {}
    
    public function getRates(Request $request)
    {
        $rates = $this->shiptime->rates()->getRates($rateRequest);
        return response()->json($rates);
    }
}
```

## Common Operations

### Get Shipping Rates
```php
$rates = $shiptime->rates()->getRates($rateRequest);
```

### Create Shipment
```php
$shipment = $shiptime->shipments()->createShipment($shipRequest);
```

### Track Shipment
```php
$tracking = $shiptime->track()->track($shipmentId);
```

### Download Label
```php
$pdf = $shiptime->shipments()->getLabel($shipmentId);
file_put_contents('label.pdf', $pdf);
```

### Schedule Pickup
```php
$pickup = $shiptime->pickups()->schedulePickup($pickupRequest);
```

## Error Handling

```php
use Tigusigalpa\ShipTime\Exceptions\AuthenticationException;
use Tigusigalpa\ShipTime\Exceptions\ValidationException;

try {
    $rates = $shiptime->rates()->getRates($request);
} catch (AuthenticationException $e) {
    // Invalid credentials
} catch (ValidationException $e) {
    // Invalid request data
} catch (\Exception $e) {
    // Other errors
}
```

## Next Steps

- 📖 Read the full [README](README.md)
- 💻 Check out [Examples](examples/)
- 📚 Review [API Documentation](docs/API.md)
- 🔧 See [Installation Guide](docs/INSTALLATION.md)

## Support

- 📧 Email: sovletig@gmail.com
- 🐛 Issues: [GitHub Issues](https://github.com/tigusigalpa/shiptime-php/issues)
- 📖 Docs: [ShipTime API](https://restapi.shiptime.com/doc/index.html)
