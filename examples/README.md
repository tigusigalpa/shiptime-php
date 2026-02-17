# ShipTime PHP Examples

This directory contains practical examples demonstrating how to use the ShipTime PHP client library.

## Available Examples

### 1. Basic Usage (`basic-usage.php`)

Demonstrates how to:
- Initialize the ShipTime client
- Create addresses
- Get shipping rates
- Handle errors

**Run:**
```bash
php examples/basic-usage.php
```

### 2. Create Shipment (`create-shipment.php`)

Shows the complete workflow for:
- Getting shipping rates
- Selecting a carrier/service
- Creating a shipment
- Downloading the shipping label

**Run:**
```bash
php examples/create-shipment.php
```

### 3. Track Shipment (`track-shipment.php`)

Demonstrates how to:
- Track a shipment by ID
- View tracking history
- Access proof of delivery information

**Run:**
```bash
php examples/track-shipment.php
```

## Configuration

Before running the examples, set your API credentials as environment variables:

```bash
export SHIPTIME_API_KEY="your_api_key"
export SHIPTIME_API_SECRET="your_api_secret"
```

Or edit the example files directly to replace the placeholder credentials.

## Requirements

- PHP 8.1 or higher
- Composer dependencies installed (`composer install`)
- Valid ShipTime API credentials

## Getting API Credentials

1. Sign up or log in at [https://app.shiptime.com](https://app.shiptime.com)
2. Navigate to API settings
3. Generate your API key and secret

## Support

For more information, see the main [README.md](../README.md) or visit the [ShipTime API documentation](https://restapi.shiptime.com/doc/index.html).
