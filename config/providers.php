<?php

// Printing provider portal. It answers only on its own host, e.g. providers.imotion.my.
return [
    'host' => env('PROVIDER_HOST') ?: 'providers.'.preg_replace('/^www\./', '', (string) parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),

    'products' => [
        'cartons' => 'Folding cartons and boxes',
        'mailers' => 'Mailer boxes',
        'sleeves' => 'Sleeves',
        'bags' => 'Paper bags',
        'labels' => 'Labels and stickers',
        'cups' => 'Cups and cup sleeves',
    ],

    // Side menu of the signed-in pages. 'dashboard' and 'profile' are built; the other paths show "not built yet".
    'menu' => [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'path' => 'dashboard'],
        ['label' => 'Point Of Sale', 'icon' => 'pos', 'path' => 'point-of-sale'],
        ['label' => 'CRM', 'icon' => 'crm', 'path' => 'crm'],
        ['label' => 'Quotes', 'icon' => 'quotes', 'path' => 'quotes'],
        ['label' => 'Orders', 'icon' => 'orders', 'path' => 'orders'],
        ['label' => 'Production', 'icon' => 'production', 'children' => [
            ['label' => 'Job board', 'path' => 'production/jobs'],
            ['label' => 'Schedule', 'path' => 'production/schedule'],
        ]],
        ['label' => 'Inventory', 'icon' => 'inventory', 'path' => 'inventory'],
        ['label' => 'Accounting', 'icon' => 'accounting', 'path' => 'accounting'],
        ['label' => 'Reports', 'icon' => 'reports', 'path' => 'reports'],
        ['label' => 'Settings', 'icon' => 'settings', 'path' => 'profile'],
    ],

    'states' => [
        'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis',
        'Pulau Pinang', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu',
        'Kuala Lumpur', 'Labuan', 'Putrajaya',
    ],
];
