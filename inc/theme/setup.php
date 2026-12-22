<?php
defined('ABSPATH') || exit();

function football_shop_theme_setup(): void {
    load_theme_textdomain('football-shop', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('custom-logo', [
        'height' => 120,
        'width' => 360,
        'flex-height' => true,
        'flex-width' => true,
    ]);
    add_image_size('football-shirt-card', 600, 750, true);
    add_image_size('football-league-banner', 1200, 600, true);
    register_nav_menus([
        'primary' => __('Menu główne', 'football-shop'),
        'footer' => __('Menu stopki', 'football-shop'),
        'top_bar' => __('Pasek górny', 'football-shop'),
    ]);
}
add_action('after_setup_theme', 'football_shop_theme_setup');

function football_shop_register_sidebars(): void {
    register_sidebar([
        'name' => __('Filtry sklepu', 'football-shop'),
        'id' => 'shop-sidebar',
        'description' => __('Widżety wyświetlane w panelu filtrów katalogu.', 'football-shop'),
        'before_widget' => '<section id="%1$s" class="shop-filter-widget widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);
}
add_action('widgets_init', 'football_shop_register_sidebars');

function football_shop_has_usable_primary_menu(): bool {
    $locations = get_nav_menu_locations();
    $menu_id = isset($locations['primary']) ? (int) $locations['primary'] : 0;
    if (!$menu_id) {
        return false;
    }

    $items = wp_get_nav_menu_items($menu_id);
    if (!$items) {
        return false;
    }

    $placeholder_labels = ['a', 'bbbbbbbbbbbbbb', 'cccccccc', 'dddddddddd dddddd'];
    foreach ($items as $item) {
        if (!in_array(strtolower(trim(wp_strip_all_tags($item->title))), $placeholder_labels, true)) {
            return true;
        }
    }

    return false;
}

function football_shop_render_default_primary_menu(): void {
    $store_url = function_exists('football_shop_english_store_url')
        ? football_shop_english_store_url('shop')
        : '';
    $store_url = $store_url ?: home_url('/');

    $items = [
        ['label' => __('Sklep', 'football-shop'), 'url' => $store_url],
        [
            'label' => __('Premier League', 'football-shop'),
            'url' => add_query_arg('fs_kategoria', 'premier-league-ligi', $store_url),
        ],
        [
            'label' => __('LaLiga', 'football-shop'),
            'url' => add_query_arg('fs_kategoria', 'laliga-ligi', $store_url),
        ],
        [
            'label' => __('Serie A', 'football-shop'),
            'url' => add_query_arg('fs_kategoria', 'serie-a', $store_url),
        ],
        [
            'label' => __('Bundesliga', 'football-shop'),
            'url' => add_query_arg('fs_kategoria', 'bundesliga', $store_url),
        ],
        [
            'label' => __('Ligue 1', 'football-shop'),
            'url' => add_query_arg('fs_kategoria', 'ligue-1', $store_url),
        ],
        [
            'label' => __('Koszyk', 'football-shop'),
            'url' => class_exists('WooCommerce') ? wc_get_cart_url() : $store_url,
        ],
        [
            'label' => __('Moje konto', 'football-shop'),
            'url' => class_exists('WooCommerce')
                ? get_permalink((int) get_option('woocommerce_myaccount_page_id'))
                : wp_login_url(),
        ],
    ];

    echo '<ul class="main-menu">';
    foreach ($items as $item) {
        if (is_wp_error($item['url']) || !$item['url']) {
            continue;
        }
        echo '<li><a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a></li>';
    }
    echo '</ul>';
}
