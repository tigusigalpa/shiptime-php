<?php

return [
    /*
    |--------------------------------------------------------------------------
    | ShipTime API Credentials
    |--------------------------------------------------------------------------
    |
    | Your ShipTime API key and secret. You can obtain these from your
    | ShipTime account at https://app.shiptime.com
    |
    */

    'api_key' => env('SHIPTIME_API_KEY'),
    'api_secret' => env('SHIPTIME_API_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | ShipTime API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the ShipTime REST API. You should not need to change
    | this unless ShipTime provides a different endpoint.
    |
    */

    'base_url' => env('SHIPTIME_BASE_URL', 'https://restapi.shiptime.com/rest'),
];
