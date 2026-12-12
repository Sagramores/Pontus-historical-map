<?php

return [
    'locales' => ['el' => 'Ελληνικά', 'en' => 'English'],
    'default_locale' => 'el',
    'consent_version' => '2026-12-v1',
    'map' => ['center' => [40.9, 38.5], 'zoom' => 6],
    'tiles' => [
        'url' => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        'attribution' => '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    ],
    'roles' => ['admin', 'curator', 'researcher', 'visitor'],
    'statuses' => ['draft', 'review', 'published'],
];
