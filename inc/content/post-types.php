<?php
defined('ABSPATH') || exit();

function football_shop_register_post_types(): void {
    // Kolekcje specjalne (np. Koszulki Retro, Serie Limitowane)
    register_post_type('kolekcje', [
        'labels' => [
            'name' => 'Kolekcje',
            'singular_name' => 'Kolekcja',
        ],
        'public' => false,
        'has_archive' => false,
        'show_in_rest' => false,
        'menu_icon' => 'dashicons-shirt',
        'rewrite' => ['slug' => 'kolekcje'],
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
    ]);

    // Opinie klientów
    register_post_type('opinie', [
        'labels' => [
            'name' => 'Opinie Klientów',
            'singular_name' => 'Opinia',
        ],
        'public' => true,
        'publicly_queryable' => false,
        'exclude_from_search' => true,
        'has_archive' => false,
        'rewrite' => false,
        'show_in_rest' => true,
        'show_in_nav_menus' => false,
        'menu_icon' => 'dashicons-star-filled',
        'supports' => ['title', 'editor'],
    ]);
}

add_action('init', 'football_shop_register_post_types');
