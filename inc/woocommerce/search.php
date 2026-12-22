<?php
defined('ABSPATH') || exit();

function football_shop_normalize_search_phrase(string $phrase): string {
    $phrase = strtolower(remove_accents(wp_strip_all_tags($phrase)));
    $phrase = preg_replace('/\b(fc|cf|afc|club|klub)\b/u', ' ', $phrase);
    $phrase = preg_replace('/\s+/', ' ', trim($phrase));

    return $phrase;
}

function football_shop_search_candidates(): array {
    static $candidates = null;
    if ($candidates !== null) {
        return $candidates;
    }

    $candidates = [];
    $terms = get_terms([
        'taxonomy' => ['pa_druzyna', 'product_cat'],
        'hide_empty' => true,
    ]);

    if (!is_wp_error($terms)) {
        foreach ($terms as $term) {
            $candidates[football_shop_normalize_search_phrase($term->name)] = $term->name;
        }
    }

    $products = get_posts([
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 100,
        'update_post_term_cache' => false,
        'update_post_meta_cache' => false,
    ]);

    foreach ($products as $product) {
        $title = get_the_title($product);
        $candidates[football_shop_normalize_search_phrase($title)] = $title;
    }

    return $candidates;
}

function football_shop_find_search_suggestion(string $phrase): ?string {
    $needle = football_shop_normalize_search_phrase($phrase);
    if (mb_strlen($needle) < 4) {
        return null;
    }

    $best_match = null;
    $best_distance = PHP_INT_MAX;
    foreach (football_shop_search_candidates() as $candidate => $label) {
        if ($candidate === $needle) {
            return null;
        }

        $distance = levenshtein($needle, $candidate);
        $threshold = max(1, (int) floor(max(strlen($needle), strlen($candidate)) * 0.25));
        if ($distance <= $threshold && $distance < $best_distance) {
            $best_match = $label;
            $best_distance = $distance;
        }
    }

    return $best_match;
}

function football_shop_improve_product_search(WP_Query $query): void {
    if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
        return;
    }

    $post_type = $query->get('post_type');
    if ($post_type !== 'product' && $post_type !== ['product']) {
        return;
    }

    $original_phrase = (string) $query->get('s');
    $normalized_phrase = football_shop_normalize_search_phrase($original_phrase);
    if ($normalized_phrase !== '' && $normalized_phrase !== $original_phrase) {
        $query->set('s', $normalized_phrase);
    }

    $suggestion = football_shop_find_search_suggestion($normalized_phrase);
    if ($suggestion !== null) {
        $query->set('football_shop_search_suggestion', $suggestion);
    }
}
add_action('pre_get_posts', 'football_shop_improve_product_search');

function football_shop_render_search_suggestion(): void {
    if (!is_search()) {
        return;
    }

    $suggestion = get_query_var('football_shop_search_suggestion');
    if (!$suggestion) {
        return;
    }

    $url = add_query_arg(
        [
            's' => $suggestion,
            'post_type' => 'product',
        ],
        home_url('/'),
    );

    echo '<p class="search-suggestion">' .
        esc_html__('Czy chodziło Ci o:', 'football-shop') .
        ' <a href="' .
        esc_url($url) .
        '">' .
        esc_html($suggestion) .
        '</a>?</p>';
}

add_action('wc_ajax_football_search', static function () {
    $term = isset($_GET['q']) && is_string($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
    if (mb_strlen($term) < 2 || mb_strlen($term) > 80) {
        wp_send_json([]);
    }
    $visibility = wc_get_product_visibility_term_ids();
    $excluded = [$visibility['exclude-from-search']];
    if (get_option('woocommerce_hide_out_of_stock_items') === 'yes') {
        $excluded[] = $visibility['outofstock'];
    }
    $filters = [
        [
            'taxonomy' => 'product_visibility',
            'field' => 'term_taxonomy_id',
            'terms' => $excluded,
            'operator' => 'NOT IN',
        ],
    ];
    if (taxonomy_exists('language') && function_exists('pll_get_post_language')) {
        $filters[] = [
            'taxonomy' => 'language',
            'field' => 'slug',
            'terms' => ($_GET['store_lang'] ?? '') === 'en' ? 'en' : 'pl',
        ];
    }
    $matches = get_posts([
        'post_type' => 'product',
        'post_status' => 'publish',
        'has_password' => false,
        's' => $term,
        'posts_per_page' => 5,
        'orderby' => 'relevance',
        'tax_query' => $filters,
    ]);
    $results = [];
    foreach ($matches as $post) {
        $product = wc_get_product($post);
        if (!$product) {
            continue;
        }
        $results[] = [
            'name' => wp_specialchars_decode(get_the_title($post), ENT_QUOTES),
            'url' => get_permalink($post),
            'price' => html_entity_decode(wp_strip_all_tags($product->get_price_html()), ENT_QUOTES, 'UTF-8'),
        ];
    }
    wp_send_json($results);
});
