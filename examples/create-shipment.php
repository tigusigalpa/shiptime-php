<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Tigusigalpa\ShipTime\DTOs\Address;
use Tigusigalpa\ShipTime\DTOs\LineItem;
use Tigusigalpa\ShipTime\DTOs\RateRequest;
use Tigusigalpa\ShipTime\DTOs\ShipRequest;
use Tigusigalpa\ShipTime\Enums\PackageType;
use Tigusigalpa\ShipTime\Enums\UnitOfMeasurement;
use Tigusigalpa\ShipTime\ShipTime;

// Initialize the client
$shiptime = new ShipTime(
    apiKey: getenv('SHIPTIME_API_KEY') ?: 'your_api_key',
    apiSecret: getenv('SHIPTIME_API_SECRET') ?: 'your_api_secret'
);

// Create addresses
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

$lineItem = new LineItem(
    length: 12.0,
    width: 8.0,
    height: 6.0,
    weight: 5.5
);

$rateRequest = new RateRequest(
    from: $from,
    to: $to,
    packageType: PackageType::PACKAGE,
    lineItems: [$lineItem],
    unitOfMeasurement: UnitOfMeasurement::IMPERIAL,
    shipDate: date('Y-m-d', strtotime('+1 day'))
);

try {
    // Step 1: Get rates
    echo "Step 1: Getting shipping rates...\n";
    $rateResponse = $shiptime->rates()->getRates($rateRequest);

    if (!$rateResponse->availableRates || count($rateResponse->availableRates) === 0) {
        echo "No rates available\n";
        exit(1);
    }

    // Select the first available rate
    $selectedQuote = $rateResponse->availableRates[0];
    echo "Selected: {$selectedQuote->carrierName} - {$selectedQuote->serviceName}\n";
    echo "Cost: {$selectedQuote->totalCharge->currency->value} " . 
         number_format($selectedQuote->totalCharge->amount / 100, 2) . "\n\n";

    // Step 2: Create shipment using quote ID
    echo "Step 2: Creating shipment...\n";
    $shipRequest = new ShipRequest(
        quoteId: $selectedQuote->quoteId,
        ref1: 'Order #12345',
        ref2: 'Customer ABC'
    );

    $shipResponse = $shiptime->shipments()->createShipment($shipRequest);

    echo "Shipment created successfully!\n";
    echo "Shipment ID: {$shipResponse->shipId}\n";
    
    if ($shipResponse->trackingNumbers) {
        echo "Tracking Number: {$shipResponse->trackingNumbers[0]}\n";
    }
    
    if ($shipResponse->labelUrl) {
        echo "Label URL: {$shipResponse->labelUrl}\n";
    }

    // Step 3: Download the label
    if ($shipResponse->shipId) {
        echo "\nStep 3: Downloading shipping label...\n";
        $labelPdf = $shiptime->shipments()->getLabel($shipResponse->shipId);
        
        $filename = "label-{$shipResponse->shipId}.pdf";
        file_put_contents($filename, $labelPdf);
        echo "Label saved to: {$filename}\n";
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
