<?php

/*
 * Ορισμός τύπων εγγραφών. Οδηγεί φόρμες, επικύρωση, φίλτρα και εισαγωγή.
 * subtypes: τιμή => ετικέτα (el, en) μέσω lang/*.json με κλειδί "subtype.{type}.{τιμή}"
 * fields: ειδικά πεδία που αποθηκεύονται στο records.details
 * kinds: text | number | list (χωρισμένα με ;)
 */
return [
    'dance' => [
        'icon' => '💃', 'color' => '#c0392b', 'geo' => true,
        'subtypes' => ['war', 'circle', 'line', 'couple', 'ritual', 'other'],
        'fields' => [
            'rhythm' => 'text',       // μέτρο, π.χ. 2/4, 9/8
            'tempo' => 'text',
            'participants' => 'text', // άνδρες / γυναίκες / μικτός
            'steps' => 'text',        // σύντομη περιγραφή βημάτων με δικά μας λόγια
            'instruments' => 'list',
            'variants' => 'list',
            'alt_names' => 'list',
        ],
    ],
    'costume' => [
        'icon' => '👘', 'color' => '#8e44ad', 'geo' => true,
        'subtypes' => ['female', 'male', 'child', 'bridal', 'festive', 'everyday'],
        'fields' => [
            'garments' => 'list',
            'materials' => 'list',
            'colors' => 'list',
            'accessories' => 'list',
            'occasion' => 'text',
        ],
    ],
    'place' => [
        'icon' => '📍', 'color' => '#16a085', 'geo' => true,
        'subtypes' => ['city', 'town', 'village', 'monastery', 'region', 'other'],
        'fields' => [
            'greek_name' => 'text',
            'modern_name' => 'text',
            'alt_names' => 'list',
            'country' => 'text',
        ],
    ],
    'person' => [
        'icon' => '👤', 'color' => '#2c3e50', 'geo' => true,
        'subtypes' => ['ruler', 'military', 'cleric', 'scholar', 'artist', 'other'],
        'fields' => [
            'born' => 'text',
            'died' => 'text',
            'role' => 'text',
        ],
    ],
    'music' => [
        'icon' => '🎻', 'color' => '#d35400', 'geo' => true,
        'subtypes' => ['instrument', 'song', 'style', 'other'],
        'fields' => [
            'instrument_type' => 'text',
            'strings' => 'text',
            'players' => 'list',
        ],
    ],
    'testimony' => [
        'icon' => '🎙️', 'color' => '#7f8c8d', 'geo' => true,
        'subtypes' => ['interview', 'memoir', 'letter', 'other'],
        'fields' => [
            'narrator' => 'text',      // ΠΡΟΣΟΧΗ: προσωπικά δεδομένα, μόνο με συναίνεση
            'interview_date' => 'text',
            'language' => 'text',
        ],
    ],
    'media' => [
        'icon' => '🖼️', 'color' => '#2980b9', 'geo' => true,
        'subtypes' => ['photo', 'audio', 'video', 'document', 'map'],
        'fields' => [
            'media_url' => 'text',
            'mime' => 'text',
            'duration' => 'text',
            'depicts' => 'text',
        ],
    ],
    'event' => [
        'icon' => '⚔️', 'color' => '#7b241c', 'geo' => true,
        'subtypes' => ['battle', 'resistance', 'political', 'migration', 'other'],
        'fields' => [
            'parties' => 'list',
            'outcome' => 'text',
            'date_text' => 'text',
        ],
    ],
];
