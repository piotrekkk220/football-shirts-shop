<?php
defined('ABSPATH') || exit();

// Strona opcji ACF
if (function_exists('acf_add_options_page')) {
    acf_add_options_page([
        'page_title' => __('Ustawienia motywu', 'football-shop'),
        'menu_title' => __('Ustawienia motywu', 'football-shop'),
        'menu_slug' => 'theme-settings',
        'capability' => 'edit_posts',
        'redirect' => false,
    ]);
}
