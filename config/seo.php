<?php

/*
| Business details used for search-engine metadata (titles, Open Graph,
| schema.org structured data). Keep them identical to the Google Business
| Profile so search engines can match the website to the business.
*/
return [
    'name'           => 'RN Enterprises PVT LTD',
    'alternate_names' => ['RN Enterprises', 'RN Enterprise', 'RN Enterprises Akuressa'],
    'tagline'        => 'Vehicle Sales & Import in Sri Lanka',
    'description'    => 'RN Enterprises PVT LTD, Akuressa – brand new and reconditioned cars for sale, direct personal vehicle imports from Japan and a free Sri Lanka vehicle import tax calculator.',
    'logo'           => 'images/brands/RN ENTERPRISES.png',
    'default_image'  => 'images/car1.png',

    'phone'          => '+94774884304',
    'phones'         => ['+94774884304', '+94772545144'],
    'whatsapp'       => '+94719114304',
    'email'          => 'rnenterprisespvtltdofficial@gmail.com',

    'address' => [
        'street'   => 'Paraduwa',
        'locality' => 'Akuressa',
        'region'   => 'Southern Province',
        'country'  => 'LK',
    ],
    'geo_region'    => 'LK-32',          // Matara District
    'opening_hours' => ['Mo-Su 08:30-18:00'],
    'area_served'   => 'Sri Lanka',

    // Full profile URLs (Facebook, Instagram, TikTok, YouTube, Google Business Profile).
    'social' => array_values(array_filter(explode(',', (string) env('SEO_SOCIAL_LINKS', '')))),

    // Paste the content value of the Google / Bing verification meta tags here (via .env).
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
    'bing_site_verification'   => env('BING_SITE_VERIFICATION'),
];
