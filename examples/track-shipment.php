<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Tigusigalpa\ShipTime\ShipTime;

// Initialize the client
$shiptime = new ShipTime(
    apiKey: getenv('SHIPTIME_API_KEY') ?: 'your_api_key',
    apiSecret: getenv('SHIPTIME_API_SECRET') ?: 'your_api_secret'
);

// Shipment ID to track (replace with actual ID)
$shipmentId = 12345;

try {
    echo "Tracking shipment ID: {$shipmentId}\n\n";
    
    $trackResponse = $shiptime->track()->track(
        shipmentId: $shipmentId,
        includeTime: true
    );

    $tracking = $trackResponse->trackingRecord;

    if ($tracking) {
        echo "Current Status: {$tracking->currentStatus->value}\n";
        echo str_repeat('=', 50) . "\n\n";

        if ($tracking->history) {
            echo "Tracking History:\n";
            echo str_repeat('-', 50) . "\n";
            
            foreach ($tracking->history as $event) {
                echo "Date: {$event->timestamp}\n";
                if ($event->time) {
                    echo "Time: {$event->time}\n";
                }
                echo "Status: {$event->status->value}\n";
                echo "Event: {$event->name}\n";
                if ($event->location) {
                    echo "Location: {$event->location}\n";
                }
                echo str_repeat('-', 50) . "\n";
            }
        }

        // Proof of delivery
        if ($tracking->podInfo) {
            echo "\nProof of Delivery:\n";
            echo str_repeat('=', 50) . "\n";
            echo "Signed By: {$tracking->podInfo->signedBy}\n";
            echo "Delivered At: {$tracking->podInfo->timestamp}\n";
            if ($tracking->podInfo->location) {
                echo "Location: {$tracking->podInfo->location}\n";
            }
        }
    } else {
        echo "No tracking information available\n";
    }

} catch (\Tigusigalpa\ShipTime\Exceptions\NotFoundException $e) {
    echo "Shipment not found: {$e->getMessage()}\n";
} catch (\Tigusigalpa\ShipTime\Exceptions\AuthenticationException $e) {
    echo "Authentication failed: {$e->getMessage()}\n";
} catch (\Tigusigalpa\ShipTime\Exceptions\ShipTimeException $e) {
    echo "API error: {$e->getMessage()}\n";
} catch (\Exception $e) {
    echo "Unexpected error: {$e->getMessage()}\n";
}
