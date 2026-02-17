<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Tigusigalpa\ShipTime\DTOs\Address;
use Tigusigalpa\ShipTime\DTOs\LineItem;
use Tigusigalpa\ShipTime\DTOs\RateRequest;
use Tigusigalpa\ShipTime\Enums\PackageType;
use Tigusigalpa\ShipTime\Enums\UnitOfMeasurement;
use Tigusigalpa\ShipTime\ShipTime;

// Initialize the client
$shiptime = new ShipTime(
    apiKey: getenv('SHIPTIME_API_KEY') ?: 'your_api_key',
    apiSecret: getenv('SHIPTIME_API_SECRET') ?: 'your_api_secret'
);

// Create origin address
$from = new Address(
    companyName: 'My Company',
    streetAddress: '123 Sender Street',
    city: 'Los Angeles',
    countryCode: 'US',
    state: 'CA',
    postalCode: '90001',
    attention: 'Sender Name',
    phone: '555-0001'
);

// Create destination address
$to = new Address(
    companyName: 'Customer Company',
    streetAddress: '456 Receiver Avenue',
    city: 'New York',
    countryCode: 'US',
    state: 'NY',
    postalCode: '10001',
    attention: 'Receiver Name',
    phone: '555-0002'
);

// Create line item (package details)
$lineItem = new LineItem(
    length: 12.0,
    width: 8.0,
    height: 6.0,
    weight: 5.5
);

// Create rate request
$rateRequest = new RateRequest(
    from: $from,
    to: $to,
    packageType: PackageType::PACKAGE,
    lineItems: [$lineItem],
    unitOfMeasurement: UnitOfMeasurement::IMPERIAL,
    shipDate: date('Y-m-d', strtotime('+1 day'))
);

try {
    // Get shipping rates
    echo "Getting shipping rates...\n\n";
    $rateResponse = $shiptime->rates()->getRates($rateRequest);

    if ($rateResponse->availableRates) {
        foreach ($rateResponse->availableRates as $quote) {
            echo "Carrier: {$quote->carrierName}\n";
            echo "Service: {$quote->serviceName}\n";
            echo "Total: {$quote->totalCharge->currency->value} " . 
                 number_format($quote->totalCharge->amount / 100, 2) . "\n";
            echo "Transit Days: {$quote->transitDays}\n";
            echo "Quote ID: {$quote->quoteId}\n";
            echo str_repeat('-', 50) . "\n\n";
        }
    } else {
        echo "No rates available\n";
    }

    if ($rateResponse->messages) {
        echo "Messages:\n";
        foreach ($rateResponse->messages as $message) {
            echo "- {$message}\n";
        }
    }

} catch (\Tigusigalpa\ShipTime\Exceptions\AuthenticationException $e) {
    echo "Authentication failed: {$e->getMessage()}\n";
} catch (\Tigusigalpa\ShipTime\Exceptions\ValidationException $e) {
    echo "Validation error: {$e->getMessage()}\n";
} catch (\Tigusigalpa\ShipTime\Exceptions\ShipTimeException $e) {
    echo "API error: {$e->getMessage()}\n";
} catch (\Exception $e) {
    echo "Unexpected error: {$e->getMessage()}\n";
}
