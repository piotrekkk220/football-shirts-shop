<?php
defined('ABSPATH') || exit();

/**
 * This theme supplies a complete WooCommerce presentation layer. Loading the
 * legacy WooCommerce stylesheet alongside it creates conflicting grid, float
 * and clearfix rules, so it is intentionally disabled site-wide.
 */
function football_shop_dequeue_woocommerce_styles(array $styles): array {
    return [];
}
add_filter('woocommerce_enqueue_styles', 'football_shop_dequeue_woocommerce_styles');

/** WooCommerce Blocks styles are likewise replaced by the theme presentation layer. */
function football_shop_dequeue_woocommerce_block_styles(): void {
    wp_dequeue_style('wc-blocks-style');
}
add_action('wp_enqueue_scripts', 'football_shop_dequeue_woocommerce_block_styles', 999);
add_action('wp_print_styles', 'football_shop_dequeue_woocommerce_block_styles', 999);

function football_shop_remove_default_single_product_summary(): void {
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50);
}
add_action('init', 'football_shop_remove_default_single_product_summary');

/** The product description is rendered in the custom product layout. */
function football_shop_remove_product_tabs(): void {
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
}
add_action('init', 'football_shop_remove_product_tabs');

function football_shop_remove_wc_breadcrumb(): void {
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
}
add_action('woocommerce_init', 'football_shop_remove_wc_breadcrumb');

function football_shop_cart_intro(): void {
    if (!is_cart()) {
        return;
    }

    echo '<header class="football-shop-cart-header"><p class="football-shop-cart-header__eyebrow">FootballShirts</p><h1>' .
        esc_html__('Twój koszyk', 'football-shop') .
        '</h1><p>' .
        esc_html__(
            'Sprawdź wybrane koszulki i przejdź bezpiecznie do finalizacji zamówienia.',
            'football-shop',
        ) .
        '</p></header>';
}

add_filter(
    'woocommerce_cart_shipping_method_full_label',
    static function (string $label, WC_Shipping_Rate $method): string {
        return 'free_shipping' === $method->get_method_id() ? __('Darmowa dostawa', 'football-shop') : $label;
    },
    10,
    2,
);

function football_shop_render_cart_drawer(): void {
    $count = class_exists('WooCommerce') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    $is_english_drawer =
        function_exists('football_shop_is_english_storefront_request') &&
        football_shop_is_english_storefront_request();
    $drawer_copy = static fn(string $pl, string $en): string => $is_english_drawer ? $en : $pl;
    ?>
    <div class="football-shop-cart-drawer" id="football-shop-cart-drawer" aria-hidden="true">
        <button type="button" class="football-shop-cart-drawer__backdrop" tabindex="-1" aria-label="<?php echo esc_attr(
      $drawer_copy('Zamknij koszyk', 'Close cart'),
  ); ?>"></button>
        <aside class="football-shop-cart-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="football-shop-cart-drawer-title">
            <header class="football-shop-cart-drawer__header">
                <div>
                    <p><?php echo esc_html($drawer_copy('Twój wybór', 'Your selection')); ?></p>
                    <h2 id="football-shop-cart-drawer-title"><?php echo esc_html(
         $drawer_copy('Koszyk', 'Cart'),
     ); ?> <span>(<?php echo esc_html((string) $count); ?>)</span></h2>
                </div>
                <button type="button" class="football-shop-cart-drawer__close" aria-label="<?php echo esc_attr(
        $drawer_copy('Zamknij koszyk', 'Close cart'),
    ); ?>">&times;</button>
            </header>
            <div class="widget_shopping_cart_content">
                <?php woocommerce_mini_cart(); ?>
            </div>
        </aside>
    </div>
    <?php
}

function football_shop_cart_drawer_fragments(array $fragments): array {
    $count = class_exists('WooCommerce') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    $fragments['.cart-icon__count'] =
        '<span class="cart-icon__count">' . esc_html((string) $count) . '</span>';

    ob_start();
    football_shop_render_cart_drawer();
    $fragments['.football-shop-cart-drawer'] = ob_get_clean();

    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'football_shop_cart_drawer_fragments');
/** Order non-league attribute filters by the number of matching products. */
function football_shop_order_filter_terms_by_count(array $args, array $taxonomies): array {
    if (is_admin()) {
        return $args;
    }

    $filter_taxonomies = ['pa_marka', 'pa_druzyna'];
    if (array_intersect($filter_taxonomies, $taxonomies)) {
        $args['orderby'] = 'count';
        $args['order'] = 'DESC';
    }

    return $args;
}
add_filter('get_terms_args', 'football_shop_order_filter_terms_by_count', 20, 2);

/** Apply natural ordering to size and season filters without affecting other taxonomies. */
function football_shop_order_size_and_season_terms(array $terms, array $taxonomies): array {
    if (is_admin() || (!is_shop() && !is_product_taxonomy()) || !$terms) {
        return $terms;
    }

    $taxonomy = reset($taxonomies);
    if ('pa_sezon' === $taxonomy) {
        usort($terms, static function ($first, $second): int {
            preg_match('/^(\d{4})\/(\d{2})/', $first->name, $first_match);
            preg_match('/^(\d{4})\/(\d{2})/', $second->name, $second_match);
            $first_season = isset($first_match[1], $first_match[2])
                ? (int) $first_match[1] * 100 + (int) $first_match[2]
                : 0;
            $second_season = isset($second_match[1], $second_match[2])
                ? (int) $second_match[1] * 100 + (int) $second_match[2]
                : 0;
            return $second_season === $first_season
                ? strcasecmp($first->name, $second->name)
                : $second_season <=> $first_season;
        });
    }

    if ('pa_rozmiar' === $taxonomy) {
        $letter_sizes = ['S' => 1, 'M' => 2, 'L' => 3, 'XL' => 4, 'XXL' => 5];
        usort($terms, static function ($first, $second) use ($letter_sizes): int {
            $first_name = strtoupper(trim($first->name));
            $second_name = strtoupper(trim($second->name));
            $first_rank = $letter_sizes[$first_name] ?? 100;
            $second_rank = $letter_sizes[$second_name] ?? 100;
            if ($first_rank !== $second_rank) {
                return $first_rank <=> $second_rank;
            }
            $first_number = (int) preg_replace('/\D+/', '', $first_name);
            $second_number = (int) preg_replace('/\D+/', '', $second_name);
            return $first_number === $second_number
                ? strcasecmp($first_name, $second_name)
                : $first_number <=> $second_number;
        });
    }

    return $terms;
}
add_filter('get_terms', 'football_shop_order_size_and_season_terms', 20, 2);

/** Keep category links on a product page inside the main shop and apply a category filter. */
function football_shop_product_category_filter_link(string $url, WP_Term $term, string $taxonomy): string {
    if (!is_product() || 'product_cat' !== $taxonomy) {
        return $url;
    }

    return add_query_arg('fs_kategoria', $term->slug, wc_get_page_permalink('shop'));
}
add_filter('term_link', 'football_shop_product_category_filter_link', 10, 3);

/** Apply the category selected on a product page to the main WooCommerce product query. */
function football_shop_apply_product_category_filter(WP_Query $query): void {
    if (empty($_GET['fs_kategoria'])) {
        return;
    }

    $slug = sanitize_title(wp_unslash($_GET['fs_kategoria']));
    if (!$slug || !term_exists($slug, 'product_cat')) {
        return;
    }

    $tax_query = (array) $query->get('tax_query');
    $tax_query[] = [
        'taxonomy' => 'product_cat',
        'field' => 'slug',
        'terms' => [$slug],
    ];
    $query->set('tax_query', $tax_query);
}
add_action('woocommerce_product_query', 'football_shop_apply_product_category_filter');
/** Apply all filter-form criteria together when the customer submits the form. */
function football_shop_apply_filter_form_criteria(WP_Query $query): void {
    $attribute_taxonomies = ['marka', 'rozmiar', 'sezon', 'druzyna'];
    $tax_query = (array) $query->get('tax_query');

    foreach ($attribute_taxonomies as $attribute) {
        $parameter = 'fs_' . $attribute;
        if (empty($_GET[$parameter])) {
            continue;
        }

        $terms = array_values(
            array_filter(array_map('sanitize_title', (array) wp_unslash($_GET[$parameter]))),
        );
        if (!$terms) {
            continue;
        }

        $tax_query[] = [
            'taxonomy' => wc_attribute_taxonomy_name($attribute),
            'field' => 'slug',
            'terms' => $terms,
            'operator' => 'IN',
        ];
    }

    $query->set('tax_query', $tax_query);

    $minimum = isset($_GET['fs_min_price'])
        ? (float) wc_format_decimal(wp_unslash($_GET['fs_min_price']))
        : null;
    $maximum = isset($_GET['fs_max_price'])
        ? (float) wc_format_decimal(wp_unslash($_GET['fs_max_price']))
        : null;
    if (($minimum !== null && $minimum > 0) || ($maximum !== null && $maximum > 0)) {
        $meta_query = (array) $query->get('meta_query');
        $price_query = ['key' => '_price', 'type' => 'DECIMAL(19,4)'];
        if ($minimum !== null && $minimum > 0 && $maximum !== null && $maximum > 0) {
            $price_query['value'] = [$minimum, max($minimum, $maximum)];
            $price_query['compare'] = 'BETWEEN';
        } elseif ($minimum !== null && $minimum > 0) {
            $price_query['value'] = $minimum;
            $price_query['compare'] = '>=';
        } else {
            $price_query['value'] = $maximum;
            $price_query['compare'] = '<=';
        }
        $meta_query[] = $price_query;
        $query->set('meta_query', $meta_query);
    }
}
add_action('woocommerce_product_query', 'football_shop_apply_filter_form_criteria', 20);

/** Keep the shop grid consistent across catalog and filtered views. */
function football_shop_products_per_page(): int {
    return 15;
}
add_filter('loop_shop_per_page', 'football_shop_products_per_page', 20);

/** Shipping is free; do not offer address-based shipping cost calculation. */
add_filter('woocommerce_shipping_calculator_enable', '__return_false');

/** Add a product thumbnail to the customer-facing order confirmation table. */
function football_shop_order_received_item_name(
    string $name,
    WC_Order_Item_Product $item,
    bool $is_visible,
): string {
    if (
        !is_order_received_page() &&
        !is_wc_endpoint_url('order-received') &&
        !(bool) get_query_var('order-received') &&
        !is_wc_endpoint_url('view-order')
    ) {
        return $name;
    }

    $product = $item->get_product();
    if (!$product) {
        return $name;
    }

    $image = $product->get_image('woocommerce_thumbnail', [
        'class' => 'football-shop-order-item-image',
        'loading' => 'lazy',
    ]);

    return '<span class="football-shop-order-item">' .
        $image .
        '<span class="football-shop-order-item__name">' .
        $name .
        '</span></span>';
}
add_filter('woocommerce_order_item_name', 'football_shop_order_received_item_name', 10, 3);

/** Tailor the account menu to a shop that sells physical products. */
function football_shop_account_menu_items(array $items): array {
    if (current_user_can('manage_woocommerce')) {
        return [
            'dashboard' => __('Panel administracyjny', 'football-shop'),
            'edit-account' => __('Mój profil', 'football-shop'),
            'customer-logout' => __('Wyloguj się', 'football-shop'),
        ];
    }

    if (isset($items['dashboard'])) {
        $items['dashboard'] = __('Panel klienta', 'football-shop');
    }

    unset($items['downloads'], $items['edit-address'], $items['edit-account'], $items['payment-methods']);

    return $items;
}
add_filter('woocommerce_account_menu_items', 'football_shop_account_menu_items');

/** The cart already lists delivery methods; avoid the redundant estimate notice. */
add_filter('woocommerce_shipping_estimate_html', '__return_empty_string');
add_filter('woocommerce_shipping_not_enabled_on_cart_html', '__return_empty_string');
add_filter('woocommerce_shipping_may_be_available_html', '__return_empty_string');

/** Blocks can enqueue their stylesheet while rendering a shortcode, after normal dequeue hooks run. */
function football_shop_suppress_woocommerce_block_style_tag(
    string $html,
    string $handle,
    string $href,
    string $media,
): string {
    return 'wc-blocks-style' === $handle ? '' : $html;
}
add_filter('style_loader_tag', 'football_shop_suppress_woocommerce_block_style_tag', 999, 4);
