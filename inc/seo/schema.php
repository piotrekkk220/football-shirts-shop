<?php
defined('ABSPATH') || exit();

function football_shop_public_request_path(): string {
    $path = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    return '/' . trim($path, '/') . '/';
}

function football_shop_is_store_home(): bool {
    return is_front_page() || football_shop_public_request_path() === '/en/';
}

function football_shop_default_social_image(): string {
    $path = get_template_directory() . '/assets/images/footballshirts-open-graph.jpg';
    return file_exists($path)
        ? get_template_directory_uri() . '/assets/images/footballshirts-open-graph.jpg'
        : get_theme_file_uri('docs/desktop.jpg');
}

function football_shop_canonical_url(): string {
    $request_path = football_shop_public_request_path();
    if (str_starts_with($request_path, '/en/')) {
        return home_url($request_path);
    }
    if (is_singular()) {
        return (string) get_permalink();
    }
    if (is_tax()) {
        $term = get_queried_object();
        if ($term instanceof WP_Term) {
            $url = get_term_link($term);
            return is_wp_error($url) ? home_url('/') : $url;
        }
    }
    if (is_post_type_archive('product')) {
        return home_url('/');
    }
    return home_url('/');
}

function football_shop_localized_core_canonical(string $canonical_url, WP_Post $post): string {
    $request_path = football_shop_public_request_path();
    return str_starts_with($request_path, '/en/') ? home_url($request_path) : $canonical_url;
}
add_filter('get_canonical_url', 'football_shop_localized_core_canonical', 20, 2);

function football_shop_output_store_schema(): void {
    if (!football_shop_is_store_home()) {
        return;
    }
    $url = football_shop_canonical_url();
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'OnlineStore',
        '@id' => $url . '#store',
        'name' => get_bloginfo('name'),
        'url' => $url,
        'inLanguage' => str_starts_with(football_shop_public_request_path(), '/en/') ? 'en' : 'pl',
        'description' => football_shop_social_description(),
    ];
    $phone = get_option('football_shop_company_phone', '');
    $email = get_option('football_shop_company_email', '');
    $address = get_option('football_shop_company_address', '');
    $image = football_shop_default_social_image();
    if ($phone) {
        $schema['telephone'] = $phone;
    }
    if ($email) {
        $schema['email'] = $email;
    }
    if ($address) {
        $schema['address'] = [
            '@type' => 'PostalAddress',
            'streetAddress' => $address,
            'addressCountry' => 'PL',
        ];
    }
    if ($image) {
        $schema['image'] = $image;
    }
    $logo_id = (int) get_theme_mod('custom_logo');
    if ($logo_id) {
        $schema['logo'] = wp_get_attachment_image_url($logo_id, 'full');
    }
    echo '<script type="application/ld+json">' .
        wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) .
        '</script>' .
        "\n";
}
add_action('wp_head', 'football_shop_output_store_schema', 20);

function football_shop_social_description(): string {
    $english = football_shop_is_english();
    if (football_shop_is_store_home()) {
        return $english
            ? 'Browse football shirts for fans and collectors at FootballShirts. Filter the collection by team, brand, season and size.'
            : 'Koszulki piłkarskie dla kibiców i kolekcjonerów w FootballShirts. Wybierz drużynę, markę, sezon i rozmiar, aby znaleźć swój model.';
    }
    if (is_product()) {
        $name = wp_strip_all_tags(get_the_title(get_queried_object_id()), true);
        return sprintf(
            $english
                ? '%s at FootballShirts. Explore the product photos, check available sizes and see delivery options.'
                : '%s w FootballShirts. Obejrzyj zdjęcia produktu, sprawdź dostępne rozmiary i opcje dostawy.',
            $name,
        );
    }
    if ($english) {
        return football_shop_english_social_description('');
    }
    if (is_page()) {
        return get_the_title(get_queried_object_id()) . ' – informacje dla klientów sklepu z koszulkami piłkarskimi FootballShirts.';
    }
    if (is_product_category()) {
        $description = wp_strip_all_tags(term_description());
        if ($description) {
            return wp_trim_words($description, 30, '');
        }
        return sprintf(__('Oferta koszulek piłkarskich: %s.', 'football-shop'), single_term_title('', false));
    }
    return get_bloginfo('description') ?:
        __('FootballShirts – koszulki piłkarskie dla kibiców i kolekcjonerów.', 'football-shop');
}

function football_shop_output_meta_description(): void {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || class_exists('All_in_One_SEO_Pack')) {
        return;
    }
    $description = football_shop_social_description();
    if ($description) {
        echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    }
}
add_action('wp_head', 'football_shop_output_meta_description', 5);

function football_shop_output_social_meta(): void {
    if (is_admin()) {
        return;
    }
    $title = wp_get_document_title();
    $description = football_shop_social_description();
    $url = football_shop_canonical_url();
    $type = is_product() ? 'product' : 'website';
    $image = is_product() && has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : '';
    if (!$image) {
        $logo_id = (int) get_theme_mod('custom_logo');
        $image = $logo_id
            ? wp_get_attachment_image_url($logo_id, 'full')
            : football_shop_default_social_image();
    }
    echo '<meta property="og:site_name" content="FootballShirts">' . "\n";
    echo '<meta property="og:locale" content="' .
        esc_attr(str_starts_with(football_shop_public_request_path(), '/en/') ? 'en_US' : 'pl_PL') .
        '">' .
        "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    if ($image) {
        echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
}
add_action(
    'wp_head',
    'football_shop_output_social_meta',
    8,
); /** Lightweight XML sitemap for the public portfolio pages and product catalogue. */
function football_shop_register_sitemap(): void {
    add_rewrite_rule('^sitemap\\.xml$', 'index.php?football_shop_sitemap=1', 'top');
}
add_action('init', 'football_shop_register_sitemap');

function football_shop_sitemap_query_var(array $vars): array {
    $vars[] = 'football_shop_sitemap';
    return $vars;
}
add_filter('query_vars', 'football_shop_sitemap_query_var');

function football_shop_render_sitemap(): void {
    if ('1' !== (string) get_query_var('football_shop_sitemap')) {
        return;
    }

    $utility_page_ids = array_filter([
        function_exists('wc_get_page_id') ? (int) wc_get_page_id('cart') : 0,
        function_exists('wc_get_page_id') ? (int) wc_get_page_id('checkout') : 0,
        function_exists('wc_get_page_id') ? (int) wc_get_page_id('myaccount') : 0,
    ]);
    $excluded_page_ids = $utility_page_ids;
    if (function_exists('pll_get_post_translations')) {
        foreach ($utility_page_ids as $page_id) {
            $excluded_page_ids = array_merge(
                $excluded_page_ids,
                array_values(pll_get_post_translations($page_id)),
            );
        }
    }
    $excluded_page_ids = array_values(array_unique(array_map('intval', $excluded_page_ids)));

    $items = get_posts([
        'post_type' => ['page', 'product'],
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'post__not_in' => $excluded_page_ids,
        'lang' => '',
        'orderby' => 'modified',
        'order' => 'DESC',
    ]);

    status_header(200);
    header('Content-Type: application/xml; charset=UTF-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' .
        "\n";
    foreach ($items as $item) {
        echo "\t<url><loc>" .
            esc_xml(get_permalink($item)) .
            '</loc><lastmod>' .
            esc_xml(get_post_modified_time('c', true, $item)) .
            '</lastmod>';
        if (function_exists('pll_get_post_translations')) {
            foreach (pll_get_post_translations($item->ID) as $language => $translation_id) {
                echo '<xhtml:link rel="alternate" hreflang="' .
                    esc_attr($language) .
                    '" href="' .
                    esc_url(get_permalink($translation_id)) .
                    '" />';
            }
        }
        echo "</url>\n";
    }
    echo '</urlset>';
    exit();
}
add_action('template_redirect', 'football_shop_render_sitemap', 0);

function football_shop_robots_txt(string $output, bool $public): string {
    if (!$public) {
        return $output;
    }
    $sitemap = 'Sitemap: ' . home_url('/sitemap.xml');
    $output = preg_replace('/^Sitemap:.*$/mi', $sitemap, $output) ?? $output;
    return str_contains($output, $sitemap) ? $output : rtrim($output) . "\n\n" . $sitemap . "\n";
}
add_filter('robots_txt', 'football_shop_robots_txt', 10, 2);

function football_shop_output_product_archive_canonical(): void {
    if (!is_post_type_archive('product')) {
        return;
    }
    echo '<link rel="canonical" href="' . esc_url(football_shop_canonical_url()) . '">' . "\n";
}
add_action('wp_head', 'football_shop_output_product_archive_canonical', 7);
add_filter('wp_robots', static function (array $robots): array {
    if (is_404() || is_search() || is_cart() || is_checkout() || is_account_page()) {
        $robots['follow'] = true;
        $robots['noindex'] = true;
    }
    if (
        !empty($robots['noindex']) ||
        array_intersect(
            [
                'fs_kategoria',
                'fs_druzyna',
                'fs_marka',
                'fs_rozmiar',
                'fs_sezon',
                'fs_min_price',
                'fs_max_price',
                'orderby',
            ],
            array_keys($_GET),
        )
    ) {
        unset($robots['index']);
        $robots['noindex'] = true;
    }
    return $robots;
});

/** The store archive has no page translations in the standard language switcher. */
function football_shop_home_alternates(): void {
    if (!football_shop_is_store_home() || is_search() || is_paged() || is_404()) {
        return;
    }
    foreach (['pl' => '/', 'en' => '/en/', 'x-default' => '/'] as $language => $path) {
        printf(
            "<link rel=\"alternate\" hreflang=\"%s\" href=\"%s\">\n",
            esc_attr($language),
            esc_url(home_url($path)),
        );
    }
}
add_action('wp_head', 'football_shop_home_alternates', 8);

/** Informational pages are separate from WooCommerce product and store schemas. */
add_action('wp_head', static function () {
    if (!is_page() || football_shop_is_store_home() || is_cart() || is_checkout() || is_account_page()) {
        return;
    }
    $page = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => wp_get_document_title(),
        'description' => football_shop_social_description(),
        'inLanguage' => football_shop_is_english() ? 'en' : 'pl',
        'url' => football_shop_canonical_url(),
    ];
    printf(
        "<script type=\"application/ld+json\">%s</script>\n",
        wp_json_encode($page, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG),
    );
}, 20);
