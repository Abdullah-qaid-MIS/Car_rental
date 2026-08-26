<?php
return [
    'nav' => [
        ['label' => 'home', 'href' => 'index.html', 'active_on' => ['index.html']],
        ['label' => 'about', 'href' => 'about.php', 'active_on' => ['about.php']],
        ['label' => 'services', 'href' => 'services.php', 'active_on' => ['services.php']],
       // ['label' => 'pricing', 'href' => 'pricing.php', 'active_on' => ['pricing.php']],
        ['label' => 'cars', 'href' => 'car.php', 'active_on' => ['car.php', 'car-single.php']],
        //['label' => 'blog', 'href' => 'blog.php', 'active_on' => ['blog.php', 'blog-single.php']],
        ['label' => 'contact', 'href' => 'contact.php', 'active_on' => ['contact.php']],
    ],
    'footer' => [
        'information' => [
            ['label' => 'about', 'href' => 'about.php'],
            ['label' => 'services', 'href' => 'services.php'],
            ['label' => 'footer_terms', 'href' => '#'],
            ['label' => 'footer_best_price', 'href' => '#'],
            ['label' => 'footer_privacy', 'href' => '#'],
        ],
        'support' => [
            ['label' => 'footer_faq', 'href' => '#'],
            ['label' => 'footer_payment', 'href' => '#'],
            ['label' => 'footer_tips', 'href' => '#'],
            ['label' => 'footer_how_it_works', 'href' => '#'],
            ['label' => 'contact', 'href' => 'contact.php'],
        ],
    ],
];
