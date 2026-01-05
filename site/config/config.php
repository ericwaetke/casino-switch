<?php

return [
    // Enable debug mode for development
    'debug' => true,

    // Open switch plugin configuration
    'ericwaetke.open-switch' => [
        'defaultState' => false,
        'apiKey' => 'your-secure-api-key-here'
    ],

    // Enable the API
    'api' => [
        'basicAuth' => true,
        'allowInsecure' => true // Set to false in production
    ],
];
