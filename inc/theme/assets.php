<?php
defined('ABSPATH') || exit();

function football_shop_enqueue_style(string $handle, string $file, array $dependencies = []): void {
    $theme_dir = get_template_directory();
    $path = $theme_dir . '/' . $file;

    wp_enqueue_style(
        $handle,
        get_template_directory_uri() . '/' . $file,
        $dependencies,
        file_exists($path) ? (string) filemtime($path) : wp_get_theme()->get('Version'),
    );
}

function football_shop_enqueue_assets(): void {
    $global_styles = [
        'football-shop-variables' => 'assets/css/variables.css',
        'football-shop-base' => 'assets/css/site.css',
        'football-shop-layout' => 'assets/css/layout.css',
        'football-shop-header' => 'assets/css/header.css',
        'football-shop-footer' => 'assets/css/footer.css',
        'football-shop-motion' => 'assets/css/motion.css',
    ];

    foreach ($global_styles as $handle => $file) {
        football_shop_enqueue_style($handle, $file);
    }

    if (is_front_page() || is_shop() || is_product_taxonomy() || is_search()) {
        football_shop_enqueue_style('football-shop-shop', 'assets/css/shop.css');
        football_shop_enqueue_style('football-shop-cards', 'assets/css/cards.css');
        football_shop_enqueue_style('football-shop-woocommerce', 'assets/css/woocommerce.css');
    }

    if (is_product()) {
        football_shop_enqueue_style('football-shop-single-product', 'assets/css/single-product.css');
        football_shop_enqueue_style('football-shop-cards', 'assets/css/cards.css');
    }

    if (is_cart() || is_checkout() || is_account_page()) {
        football_shop_enqueue_style('football-shop-account', 'assets/css/account.css');
        football_shop_enqueue_style('football-shop-demo-commerce', 'assets/css/demo-commerce.css');
    }

    $modules = ['main', 'search', 'cart'];
    if (is_front_page() || is_shop() || is_product_taxonomy() || is_search()) {
        $modules[] = 'filters';
    }
    if (is_product()) {
        $modules[] = 'gallery';
    }
    if (is_account_page()) {
        $modules[] = 'account';
    }
    if (is_checkout() && !football_shop_local_checkout()) {
        $modules[] = 'demo-checkout';
    }

    foreach ($modules as $module) {
        $file = 'assets/js/' . $module . '.js';
        wp_enqueue_script(
            'football-shop-' . $module,
            get_theme_file_uri($file),
            $module === 'cart' ? ['jquery'] : [],
            filemtime(get_theme_file_path($file)),
            ['strategy' => 'defer', 'in_footer' => true],
        );
    }
}
add_action('wp_enqueue_scripts', 'football_shop_enqueue_assets', 100);
