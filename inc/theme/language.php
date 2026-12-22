<?php
defined('ABSPATH') || exit();

/**
 * Lightweight language switcher for the Polish and English storefront.
 * It switches WordPress/WooCommerce locale and preserves the selected language
 * in storefront links without changing the administration area.
 */
function football_shop_current_language(): string {
    if (function_exists('pll_current_language')) {
        return (string) (pll_current_language('slug') ?: 'pl');
    }

    return isset($_GET['lang']) && $_GET['lang'] === 'en' ? 'en' : 'pl';
}

function football_shop_is_english(): bool {
    return football_shop_current_language() === 'en';
}

function football_shop_switch_store_locale(): void {
    if (!is_admin() && football_shop_is_english()) {
        if (!function_exists('pll_current_language')) {
            switch_to_locale('en_US');
        }
        unload_textdomain('football-shop');
        load_textdomain('football-shop', get_template_directory() . '/languages/football-shop-en_US.mo');
    }
}
add_action('init', 'football_shop_switch_store_locale', 1);

function football_shop_translate_store_setting(string $text): string {
    if (!football_shop_is_english()) {
        return $text;
    }

    $translations = [
        'Wysyłka w 24h!' => 'Dispatch within 24 hours!',
        'Darmowa dostawa od 300 zł | Wysyłka w 24h' =>
            'Free delivery from 300 zł | Dispatch within 24 hours!',
    ];

    return $translations[$text] ?? $text;
}

function football_shop_translate_product_term(WP_Term $term, string $taxonomy): WP_Term {
    if (!football_shop_is_english() || $taxonomy !== 'pa_rodzaj-koszulki') {
        return $term;
    }

    $translations = [
        'domowa' => 'Home',
        'wyjazdowa' => 'Away',
    ];

    if (isset($translations[$term->slug])) {
        $term->name = $translations[$term->slug];
    }

    return $term;
}
add_filter('get_term', 'football_shop_translate_product_term', 10, 2);

function football_shop_translate_attribute_label(string $label, string $name): string {
    if (!football_shop_is_english()) {
        return $label;
    }

    $translations = [
        'pa_rozmiar' => 'Size',
        'pa_marka' => 'Brand',
        'pa_rodzaj-koszulki' => 'Shirt type',
        'pa_sezon' => 'Season',
        'pa_druzyna' => 'Team',
        'pa_stan' => 'Condition',
        'rozmiar' => 'Size',
        'marka' => 'Brand',
        'druzyna' => 'Team',
        'liga' => 'League',
        'sezon' => 'Season',
        'stan' => 'Condition',
    ];

    return $translations[$name] ?? $label;
}
add_filter('woocommerce_attribute_label', 'football_shop_translate_attribute_label', 10, 2);

function football_shop_language_url(string $language): string {
    /* The translated front page is served through the dedicated /en/ catalogue route. */
    if ($language === 'en' && is_front_page()) {
        return home_url('/en/');
    }

    /* The English product archive is a custom route, so use an explicit switch URL instead of Polylang's legacy front-page translation. */
    if ($language === 'pl' && football_shop_is_english() && !is_product() && !is_page()) {
        return add_query_arg(
            'football_shop_switch_language',
            'pl',
            trailingslashit((string) get_option('home')),
        );
    }
    $request_path = trim((string) strtok((string) ($_SERVER['REQUEST_URI'] ?? ''), '?'), '/');
    $is_english_store_archive =
        football_shop_is_english() && (is_post_type_archive('product') || $request_path === 'en');
    if ($is_english_store_archive) {
        return $language === 'en' ? home_url('/en/') : home_url('/');
    }

    if (function_exists('pll_the_languages')) {
        $languages = pll_the_languages(['raw' => 1]);
        return is_array($languages) && isset($languages[$language]['url'])
            ? (string) $languages[$language]['url']
            : '';
    }

    $current_url = home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
    return $language === 'en'
        ? add_query_arg('lang', 'en', $current_url)
        : remove_query_arg('lang', $current_url);
}

function football_shop_add_language_to_store_url(string $url): string {
    if (function_exists('pll_current_language')) {
        return $url;
    }

    if (is_admin() || !football_shop_is_english() || str_contains($url, 'wp-login.php')) {
        return $url;
    }

    return add_query_arg('lang', 'en', $url);
}
add_filter('home_url', 'football_shop_add_language_to_store_url');
add_filter('post_type_link', 'football_shop_add_language_to_store_url');
add_filter('page_link', 'football_shop_add_language_to_store_url');
add_filter('term_link', 'football_shop_add_language_to_store_url');

function football_shop_english_product_permalink(
    string $url,
    WP_Post $post,
    bool $leavename,
    bool $sample,
): string {
    if (
        'product' !== $post->post_type ||
        !function_exists('pll_get_post_language') ||
        'en' !== pll_get_post_language($post->ID)
    ) {
        return $url;
    }

    $site_url = untrailingslashit((string) get_option('home'));
    $relative = ltrim((string) wp_parse_url($url, PHP_URL_PATH), '/');
    return trailingslashit($site_url . '/en/' . $relative);
}
add_filter('post_type_link', 'football_shop_english_product_permalink', 20, 4);

function football_shop_register_english_product_rewrite(): void {
    $permalinks = function_exists('wc_get_permalink_structure') ? wc_get_permalink_structure() : [];
    $base = trim((string) ($permalinks['product_rewrite_slug'] ?? 'product'), '/');
    if ('' !== $base && !str_contains($base, '%')) {
        add_rewrite_rule(
            '^en/' . preg_quote($base, '/') . '/([^/]+)/?$',
            'index.php?product=$matches[1]&lang=en',
            'top',
        );
    }
}
add_action('init', 'football_shop_register_english_product_rewrite', 20);
