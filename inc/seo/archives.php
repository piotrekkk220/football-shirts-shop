<?php
defined('ABSPATH') || exit();

function football_shop_remove_test_archives_from_sitemaps(array $post_types): array {
    unset($post_types['post']);
    return $post_types;
}
add_filter('wp_sitemaps_post_types', 'football_shop_remove_test_archives_from_sitemaps');
function football_shop_remove_test_taxonomies_from_sitemaps(array $taxonomies): array {
    unset($taxonomies['category']);
    return $taxonomies;
}
add_filter('wp_sitemaps_taxonomies', 'football_shop_remove_test_taxonomies_from_sitemaps');
function football_shop_remove_user_sitemap_provider($provider, string $name) {
    return 'users' === $name ? false : $provider;
}
add_filter('wp_sitemaps_add_provider', 'football_shop_remove_user_sitemap_provider', 10, 2);
function football_shop_disable_test_archives(): void {
    global $wp, $wp_query;

    if (is_author() || is_category('uncategorized') || 'kolekcje' === trim((string) $wp->request, '/')) {
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
        include get_404_template();
        exit();
    }
}
add_action('template_redirect', 'football_shop_disable_test_archives');
/** Keep one public catalogue URL and keep transactional pages out of search results. */
function football_shop_redirect_legacy_shop_page(): void {
    if (is_page('shop') && !is_front_page()) {
        wp_safe_redirect(home_url('/'), 301);
        exit();
    }
}
add_action('template_redirect', 'football_shop_redirect_legacy_shop_page', 1);
