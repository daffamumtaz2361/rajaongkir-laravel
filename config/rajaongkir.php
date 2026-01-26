<?php

/**
 * Config Raja Ongkir
 *
 * @see https://rajaongkir.com/
 */
return [
    'api_key' => env('RAJAONGKIR_API_KEY'),

    /**
     * Base URL for the new RajaOngkir API (komerce deployment).
     */
    'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1/'),

    /**
     * Optional request timeout (seconds).
     */
    'timeout' => env('RAJAONGKIR_TIMEOUT', 10),

    /**
     * Cache every request
     */
    'cache' => [

        'enabled' => env('RAJAONGKIR_CACHE_ENABLED', false),

        /*
         * Supported: "file", "redis"
         */

        'store' => env('RAJAONGKIR_CACHE_DRIVER', 'file'),
    ],
];
