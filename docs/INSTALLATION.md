# Installation Guide

## Requirements

- PHP 8.1 or higher
- Composer
- Laravel 9.x, 10.x, 11.x, or 12.x (optional, for Laravel integration)

## Installation via Composer

Install the package using Composer:

```bash
composer require tigusigalpa/shiptime-php
```

## Standalone PHP Setup

For standalone PHP projects, simply require the package and use it:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Tigusigalpa\ShipTime\ShipTime;

$shiptime = new ShipTime(
    apiKey: 'your_api_key',
    apiSecret: 'your_api_secret'
);
```

## Laravel Setup

### 1. Install the Package

```bash
composer require tigusigalpa/shiptime-php
```

### 2. Publish Configuration (Optional)

The package will automatically register its service provider. To customize the configuration:

```bash
php artisan vendor:publish --tag=shiptime-config
```

This will create a `config/shiptime.php` file.

### 3. Configure Environment Variables

Add your ShipTime API credentials to your `.env` file:

```env
SHIPTIME_API_KEY=your_api_key_here
SHIPTIME_API_SECRET=your_api_secret_here
```

### 4. Use in Your Application

#### Via Dependency Injection

```php
<?php

namespace App\Http\Controllers;

use Tigusigalpa\ShipTime\ShipTime;

class ShippingController extends Controller
{
    public function __construct(
        private ShipTime $shiptime
    ) {}

    public function getRates()
    {
        $rates = $this->shiptime->rates()->getRates($rateRequest);
        return response()->json($rates);
    }
}
```

#### Via Service Container

```php
$shiptime = app(ShipTime::class);
$rates = $shiptime->rates()->getRates($rateRequest);
```

## Getting API Credentials

1. Visit [https://app.shiptime.com](https://app.shiptime.com)
2. Sign up for an account or log in
3. Navigate to the API settings section
4. Generate your API key and secret

## Verifying Installation

Create a simple test script to verify the installation:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Tigusigalpa\ShipTime\ShipTime;
use Tigusigalpa\ShipTime\Enums\CountryCode;

$shiptime = new ShipTime(
    apiKey: 'your_api_key',
    apiSecret: 'your_api_secret'
);

try {
    $location = $shiptime->location()->lookup(
        countryCode: CountryCode::US,
        postalCode: '10001'
    );
    
    echo "Installation successful!\n";
    echo "City: {$location->city}\n";
    echo "State: {$location->state}\n";
} catch (\Exception $e) {
    echo "Error: {$e->getMessage()}\n";
}
```

## Troubleshooting

### Composer Installation Issues

If you encounter issues during installation:

```bash
# Clear Composer cache
composer clear-cache

# Update Composer
composer self-update

# Try installing again
composer require tigusigalpa/shiptime-php
```

### PHP Version Issues

Ensure you're using PHP 8.1 or higher:

```bash
php -v
```

If you need to specify a PHP version:

```bash
composer require tigusigalpa/shiptime-php --ignore-platform-reqs
```

### Laravel Auto-Discovery Issues

If the service provider isn't auto-discovered, manually register it in `config/app.php`:

```php
'providers' => [
    // Other providers...
    Tigusigalpa\ShipTime\ShipTimeServiceProvider::class,
],
```

## Next Steps

- Read the [Usage Guide](../README.md#usage)
- Check out the [Examples](../examples/)
- Review the [API Reference](../README.md#api-reference)

## Support

For installation issues, please:
1. Check the [GitHub Issues](https://github.com/tigusigalpa/shiptime-php/issues)
2. Contact support at sovletig@gmail.com
