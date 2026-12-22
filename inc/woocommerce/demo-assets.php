<?php
defined('ABSPATH') || exit();

/**
 * Cart and checkout use the classic WooCommerce templates in this portfolio.
 * WooCommerce Blocks assets are not rendered there, so do not send their React
 * runtime and editor packages to visitors.
 */
function football_shop_remove_unused_demo_commerce_assets(): void {
    if (!is_cart() && !is_checkout()) {
        return;
    }

    $block_scripts = [
        'react',
        'react-jsx-runtime',
        'react-dom',
        'wc-cart-checkout-base',
        'wc-cart-checkout-vendors',
        'wc-types',
        'wc-blocks-checkout-events',
        'wp-private-apis',
        'wp-url',
        'wp-api-fetch',
        'wc-settings',
        'wp-deprecated',
        'wp-dom',
        'wp-escape-html',
        'wp-element',
        'wp-is-shallow-equal',
        'wp-keycodes',
        'wp-priority-queue',
        'wp-undo-manager',
        'wp-compose',
        'wp-redux-routine',
        'wp-data',
        'wc-blocks-registry',
        'wp-data-controls',
        'wp-html-entities',
        'wp-dom-ready',
        'wp-a11y',
        'moment',
        'wp-date',
        'wp-primitives',
        'wp-rich-text',
        'wp-theme',
        'wp-warning',
        'wp-components',
        'wp-notices',
        'wc-blocks-middleware',
        'wc-blocks-data-store',
        'wc-sanitize',
        'wc-blocks-components',
        'wc-blocks-checkout',
        'wc-blocks-shared-context',
        'wc-blocks-shared-hocs',
        'wc-price-format',
        'wp-autop',
        'wp-plugins',
        'wp-style-engine',
        'wp-wordcount',
        'wc-payment-method-bacs',
        'wc-payment-method-cod',
        'wc-cart-block-frontend',
    ];
    foreach ($block_scripts as $handle) {
        wp_dequeue_script($handle);
    }

    foreach (['sourcebuster-js', 'wc-order-attribution'] as $handle) {
        wp_dequeue_script($handle);
    }
    foreach (
        [
            'wc-blocks-style-all-products',
            'wc-blocks-packages-style',
            'wc-blocks-style-cart',
            'wc-blocks-style-checkout',
        ]
        as $handle
    ) {
        wp_dequeue_style($handle);
    }

    if (!football_shop_local_checkout()) {
        wp_dequeue_style('select2');
    }

    if (is_checkout() && !football_shop_local_checkout()) {
        foreach (['wc-checkout', 'wc-country-select', 'wc-address-i18n', 'selectWoo'] as $handle) {
            wp_dequeue_script($handle);
        }
    }
}
add_action('wp_enqueue_scripts', 'football_shop_remove_unused_demo_commerce_assets', 1000);
/* WooCommerce Blocks queues some assets very late; remove them immediately before print. */
add_action('wp_print_styles', 'football_shop_remove_unused_demo_commerce_assets', 0);
add_action('wp_footer', 'football_shop_remove_unused_demo_commerce_assets', 19);
add_action('wp_print_footer_scripts', 'football_shop_remove_unused_demo_commerce_assets', 999);
/** Final print-stage guard for assets registered by payment extensions after wp_enqueue_scripts. */
function football_shop_filter_demo_commerce_scripts(array $handles): array {
    if (!is_cart() && !is_checkout()) {
        return $handles;
    }

    $remove = [
        'react',
        'react-jsx-runtime',
        'react-dom',
        'wc-cart-checkout-base',
        'wc-cart-checkout-vendors',
        'wc-types',
        'wc-blocks-checkout-events',
        'wp-private-apis',
        'wp-url',
        'wp-api-fetch',
        'wc-settings',
        'wp-deprecated',
        'wp-dom',
        'wp-escape-html',
        'wp-element',
        'wp-is-shallow-equal',
        'wp-keycodes',
        'wp-priority-queue',
        'wp-undo-manager',
        'wp-compose',
        'wp-redux-routine',
        'wp-data',
        'wc-blocks-registry',
        'wp-data-controls',
        'wp-html-entities',
        'wp-dom-ready',
        'wp-a11y',
        'moment',
        'wp-date',
        'wp-primitives',
        'wp-rich-text',
        'wp-theme',
        'wp-warning',
        'wp-components',
        'wp-notices',
        'wc-blocks-middleware',
        'wc-blocks-data-store',
        'wc-sanitize',
        'wc-blocks-components',
        'wc-blocks-checkout',
        'wc-blocks-shared-context',
        'wc-blocks-shared-hocs',
        'wc-price-format',
        'wp-autop',
        'wp-plugins',
        'wp-style-engine',
        'wp-wordcount',
        'wc-payment-method-bacs',
        'wc-payment-method-cod',
        'wc-cart-block-frontend',
        'sourcebuster-js',
        'wc-order-attribution',
    ];
    if (is_checkout() && !football_shop_local_checkout()) {
        $remove = array_merge($remove, ['wc-checkout', 'wc-country-select', 'wc-address-i18n', 'selectWoo']);
    }
    return array_values(array_diff($handles, $remove));
}
add_filter('print_scripts_array', 'football_shop_filter_demo_commerce_scripts', PHP_INT_MAX);
