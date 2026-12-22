<?php
defined('ABSPATH') || exit();

function football_shop_english_page_routes(): array {
    static $routes = null;
    if (null !== $routes) {
        return $routes;
    }
    $routes = [];
    if (!function_exists('pll_get_post') || !function_exists('pll_get_post_language')) {
        return $routes;
    }
    $polish_routes = [
        (int) get_option('page_on_front') => '',
        (int) wc_get_page_id('cart') => 'cart',
        (int) wc_get_page_id('checkout') => 'checkout',
        (int) wc_get_page_id('myaccount') => 'my-account',
    ];
    $legal_routes = [
        'regulamin' => 'terms-and-conditions',
        'polityka-prywatnosci' => 'privacy-policy',
        'zwroty-i-reklamacje' => 'returns-and-complaints',
        'dostawa-i-platnosci' => 'delivery-and-payments',
    ];
    foreach ($legal_routes as $polish_slug => $english_path) {
        $page = get_page_by_path($polish_slug);
        if ($page) {
            $polish_routes[(int) $page->ID] = $english_path;
        }
    }
    foreach ($polish_routes as $polish_id => $english_path) {
        if ($polish_id <= 0) {
            continue;
        }
        $english_id = (int) pll_get_post($polish_id, 'en');
        if ($english_id > 0) {
            $routes[$english_id] = $english_path;
        }
    }
    return $routes;
}

function football_shop_english_page_permalink(string $url, int $post_id, bool $sample = false): string {
    $routes = football_shop_english_page_routes();
    if (!isset($routes[$post_id])) {
        return $url;
    }
    $path = $routes[$post_id] === '' ? '/en/' : '/en/' . $routes[$post_id] . '/';
    return home_url($path);
}
add_filter('page_link', 'football_shop_english_page_permalink', 30, 3);

function football_shop_register_english_page_rewrites(): void {
    add_rewrite_rule('^en/?$', 'index.php?post_type=product&lang=en', 'top');
    foreach (football_shop_english_page_routes() as $page_id => $path) {
        add_rewrite_rule(
            '^en/' . preg_quote($path, '/') . '/?$',
            'index.php?page_id=' . $page_id . '&lang=en',
            'top',
        );
    }
}
add_action('init', 'football_shop_register_english_page_rewrites', 30);
/** Keep the WooCommerce thank-you endpoint inside the English checkout route. */
function football_shop_register_english_order_received_rewrite(): void {
    if (!function_exists('pll_get_post')) {
        return;
    }
    $english_checkout = (int) pll_get_post((int) wc_get_page_id('checkout'), 'en');
    if ($english_checkout > 0) {
        add_rewrite_rule(
            '^en/checkout/order-received/([0-9]+)/?$',
            'index.php?page_id=' . $english_checkout . '&order-received=$matches[1]&lang=en',
            'top',
        );
    }
}
add_action('init', 'football_shop_register_english_order_received_rewrite', 31);
/** English equivalents of every customer-account endpoint used by WooCommerce. */
function football_shop_register_english_account_endpoint_rewrites(): void {
    if (!function_exists('pll_get_post')) {
        return;
    }
    $account_id = (int) pll_get_post((int) wc_get_page_id('myaccount'), 'en');
    if ($account_id <= 0) {
        return;
    }
    $base = 'index.php?page_id=' . $account_id . '&lang=en&';
    $endpoints = [
        'orders',
        'edit-address',
        'edit-account',
        'payment-methods',
        'add-payment-method',
        'customer-logout',
        'lost-password',
    ];
    foreach ($endpoints as $endpoint) {
        add_rewrite_rule(
            '^en/my-account/' . preg_quote($endpoint, '/') . '/?$',
            $base . $endpoint . '=1',
            'top',
        );
    }
    add_rewrite_rule('^en/my-account/view-order/([0-9]+)/?$', $base . 'view-order=$matches[1]', 'top');
}
add_action('init', 'football_shop_register_english_account_endpoint_rewrites', 32);

function football_shop_flush_english_account_endpoint_rewrites_once(): void {
    if (get_option('football_shop_en_account_endpoint_rewrite') === '1') {
        return;
    }
    flush_rewrite_rules(false);
    update_option('football_shop_en_account_endpoint_rewrite', '1', false);
}
add_action('init', 'football_shop_flush_english_account_endpoint_rewrites_once', 98);

function football_shop_keep_account_endpoint_in_english(
    string $url,
    string $endpoint,
    string $value,
    string $permalink,
): string {
    if (!football_shop_is_english()) {
        return $url;
    }
    $paths = [
        'orders',
        'edit-address',
        'edit-account',
        'payment-methods',
        'add-payment-method',
        'customer-logout',
        'lost-password',
    ];
    if (in_array($endpoint, $paths, true)) {
        return home_url('/en/my-account/' . $endpoint . '/');
    }
    if ($endpoint === 'view-order' && $value !== '') {
        return home_url('/en/my-account/view-order/' . rawurlencode($value) . '/');
    }
    return $url;
}
add_filter('woocommerce_get_endpoint_url', 'football_shop_keep_account_endpoint_in_english', 20, 4);

function football_shop_flush_english_order_received_rewrite_once(): void {
    if (get_option('football_shop_en_order_received_rewrite') === '1') {
        return;
    }
    flush_rewrite_rules(false);
    update_option('football_shop_en_order_received_rewrite', '1', false);
}
add_action('init', 'football_shop_flush_english_order_received_rewrite_once', 99);

function football_shop_english_order_received_url(string $url, WC_Order $order): string {
    if (!football_shop_is_english() && $order->get_meta('_football_shop_store_language') !== 'en') {
        return $url;
    }
    $path = '/en/checkout/order-received/' . $order->get_id() . '/';
    return add_query_arg('key', $order->get_order_key(), home_url($path));
}
add_filter('woocommerce_get_checkout_order_received_url', 'football_shop_english_order_received_url', 20, 2);

function football_shop_english_document_title(string $title): string {
    if (!football_shop_is_english()) {
        return $title;
    }
    if (is_front_page() || is_post_type_archive('product')) {
        return 'FootballShirts | Football shirts for fans and collectors';
    }
    if (is_product()) {
        return get_the_title() . ' | FootballShirts';
    }
    if (is_product_category()) {
        return single_term_title('', false) . ' football shirts | FootballShirts';
    }
    if (is_page()) {
        return get_the_title() . ' | FootballShirts';
    }
    return 'FootballShirts | Football shirts for fans and collectors';
}
add_filter('pre_get_document_title', 'football_shop_english_document_title', 20);

function football_shop_english_social_description(string $description): string {
    if (!football_shop_is_english()) {
        return $description;
    }
    if (is_front_page() || is_post_type_archive('product')) {
        return 'Explore FootballShirts, a football-shirt store concept created as a portfolio demonstration.';
    }
    if (is_product()) {
        $excerpt = wp_strip_all_tags(get_the_excerpt());
        return $excerpt
            ? wp_trim_words($excerpt, 30, '')
            : get_the_title() . ' football shirt presented by FootballShirts.';
    }
    if (is_product_category()) {
        return 'Browse football shirts in the ' .
            single_term_title('', false) .
            ' collection at FootballShirts.';
    }
    if (is_page()) {
        $descriptions = [
            'cart-2' => 'Review the products selected in this FootballShirts portfolio demo.',
            'checkout-2' =>
                'Demonstration checkout for the FootballShirts portfolio project. No payment or delivery is processed.',
            'my-account-2' => 'Explore the read-only FootballShirts demonstration account.',
            'terms-and-conditions' => 'Terms and conditions for the FootballShirts portfolio demonstration.',
            'privacy-policy' => 'How the FootballShirts portfolio demonstration handles account data.',
            'returns-and-complaints' =>
                'Returns and complaints information for the FootballShirts portfolio demonstration.',
            'delivery-and-payments' =>
                'Delivery and payment information for the FootballShirts portfolio demonstration.',
        ];
        return $descriptions[(string) get_post_field('post_name', get_queried_object_id())] ??
            'FootballShirts is a football-shirt store concept created as a portfolio demonstration.';
    }
    return 'FootballShirts is a football-shirt store concept created as a portfolio demonstration.';
}
add_filter('football_shop_social_description', 'football_shop_english_social_description');

function football_shop_keep_english_home_url(string|false $redirect, string $requested): string|false {
    $path = untrailingslashit((string) wp_parse_url($requested, PHP_URL_PATH));
    return $path === '/en' ? false : $redirect;
}
add_filter('redirect_canonical', 'football_shop_keep_english_home_url', 20, 2);
/** Explicit PL switch for the custom English catalogue route. */
function football_shop_switch_to_polish_catalogue(): void {
    if (is_admin() || (string) ($_GET['football_shop_switch_language'] ?? '') !== 'pl') {
        return;
    }
    setcookie(
        'pll_language',
        'pl',
        time() + YEAR_IN_SECONDS,
        COOKIEPATH ?: '/',
        COOKIE_DOMAIN,
        is_ssl(),
        true,
    );
    wp_safe_redirect(trailingslashit((string) get_option('home')), 302);
    exit();
}
add_action('template_redirect', 'football_shop_switch_to_polish_catalogue', 0);
function football_shop_redirect_legacy_english_page_urls(): void {
    if (
        is_admin() ||
        !football_shop_is_english() ||
        !is_page() ||
        (function_exists('is_wc_endpoint_url') && is_wc_endpoint_url())
    ) {
        return;
    }
    $page_id = (int) get_queried_object_id();
    $routes = football_shop_english_page_routes();
    if (!isset($routes[$page_id])) {
        return;
    }
    $current =
        '/' . trim((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH), '/') . '/';
    $target = '/' . trim((string) wp_parse_url(get_permalink($page_id), PHP_URL_PATH), '/') . '/';
    if ($current !== $target) {
        wp_safe_redirect(get_permalink($page_id), 301);
        exit();
    }
}
add_action('template_redirect', 'football_shop_redirect_legacy_english_page_urls', 5);
function football_shop_redirect_legacy_english_home(): void {
    if (is_admin() || !football_shop_is_english() || !is_page()) {
        return;
    }
    $english_front = function_exists('pll_get_post')
        ? (int) pll_get_post((int) get_option('page_on_front'), 'en')
        : 0;
    if ((int) get_queried_object_id() !== $english_front) {
        return;
    }
    $current =
        '/' . trim((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH), '/') . '/';
    if ($current !== '/en/') {
        wp_safe_redirect(home_url('/en/'), 301);
        exit();
    }
}
add_action('template_redirect', 'football_shop_redirect_legacy_english_home', 4);
/** The old Polylang front-page translation was mistakenly exposed as the Polish switch target. */
function football_shop_redirect_obsolete_en_home_to_polish(): void {
    if (is_admin()) {
        return;
    }
    $path =
        '/' . trim((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH), '/') . '/';
    if ($path === '/en/home-2/') {
        setcookie(
            'pll_language',
            'pl',
            time() + YEAR_IN_SECONDS,
            COOKIEPATH ?: '/',
            COOKIE_DOMAIN,
            is_ssl(),
            true,
        );
        wp_safe_redirect(trailingslashit((string) get_option('home')), 302);
        exit();
    }
}
add_action('template_redirect', 'football_shop_redirect_obsolete_en_home_to_polish', 0);

/** Keep the English shop archive on translated product posts, so product cards never link back to Polish. */
function football_shop_limit_english_product_archive(WP_Query $query): void {
    if (is_admin() || !$query->is_main_query() || !football_shop_is_english()) {
        return;
    }
    if (!$query->is_post_type_archive('product') && 'product' !== $query->get('post_type')) {
        return;
    }
    $tax_query = (array) $query->get('tax_query');
    $tax_query[] = [
        'taxonomy' => 'language',
        'field' => 'slug',
        'terms' => ['en'],
    ];
    $query->set('tax_query', $tax_query);
}
add_action('pre_get_posts', 'football_shop_limit_english_product_archive', 20);
