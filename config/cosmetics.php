<?php

return [
    'skin_types' => [
        'all' => 'All Skin Types',
        'normal' => 'Normal',
        'oily' => 'Oily',
        'dry' => 'Dry',
        'combination' => 'Combination',
        'sensitive' => 'Sensitive',
        'acne_prone' => 'Acne-Prone',
    ],

    'hair_types' => [
        'all' => 'All Hair Types',
        'normal' => 'Normal',
        'dry' => 'Dry & Damaged',
        'oily' => 'Oily',
        'curly' => 'Curly / Coily',
        'fine' => 'Fine / Thinning',
        'color_treated' => 'Color-Treated',
    ],

    'default_low_stock_threshold' => 5,
    'free_shipping_threshold' => (float) env('FREE_SHIPPING_THRESHOLD', 1500),
];
