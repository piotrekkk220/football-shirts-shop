<?php
if (!defined('ABSPATH')) {
    exit();
}

get_header();
do_action('woocommerce_before_main_content');

$shop_filters_url =
    football_shop_is_english() && function_exists('football_shop_english_store_url')
        ? football_shop_english_store_url('shop')
        : wc_get_page_permalink('shop');
$selected_category_slug = isset($_GET['fs_kategoria'])
    ? sanitize_title(wp_unslash($_GET['fs_kategoria']))
    : '';
$selected_min_price = isset($_GET['fs_min_price'])
    ? wc_format_decimal(wp_unslash($_GET['fs_min_price']))
    : '';
$selected_max_price = isset($_GET['fs_max_price'])
    ? wc_format_decimal(wp_unslash($_GET['fs_max_price']))
    : '';
$filter_attributes = [
    'marka' => __('Marka', 'football-shop'),
    'rozmiar' => __('Rozmiar', 'football-shop'),
    'sezon' => __('Sezon', 'football-shop'),
    'druzyna' => football_shop_is_english() ? 'Club or team' : 'Klub lub reprezentacja',
];
$league_parent = term_exists('Ligi', 'product_cat');
$league_parent_id = (int) (is_array($league_parent) ? $league_parent['term_id'] : $league_parent);
$league_terms = $league_parent_id
    ? get_terms([
        'taxonomy' => 'product_cat',
        'parent' => $league_parent_id,
        'hide_empty' => true,
        'orderby' => 'name',
    ])
    : [];
$featured_leagues = ['Premier League', 'LaLiga', 'Serie A', 'Bundesliga', 'Ligue 1'];
if (!is_wp_error($league_terms)) {
    usort($league_terms, static function ($first, $second) use ($featured_leagues) {
        $first_position = array_search($first->name, $featured_leagues, true);
        $second_position = array_search($second->name, $featured_leagues, true);
        $first_position = false === $first_position ? PHP_INT_MAX : $first_position;
        $second_position = false === $second_position ? PHP_INT_MAX : $second_position;
        return $first_position === $second_position
            ? strcasecmp($first->name, $second->name)
            : $first_position <=> $second_position;
    });
}
?>
<div class="shop-page-wrapper">
    <!-- Keep the mobile filter row stable even before footer scripts load. -->
    <button type="button" class="shop-filters-toggle" aria-controls="shop-sidebar-filters" aria-expanded="false">
        <span aria-hidden="true">☷</span><?php echo football_shop_is_english() ? 'Filters' : 'Filtry'; ?>
    </button>
    <noscript><style>.shop-page-wrapper .shop-filters-toggle{display:none}.shop-page-wrapper #shop-sidebar-filters{display:block}</style></noscript>
    <aside id="shop-sidebar-filters" class="shop-sidebar is-mobile-collapsible" aria-label="<?php echo esc_attr(
        football_shop_is_english() ? 'Product filters' : 'Filtry produktów',
    ); ?>">
        <form class="shop-filters-form" method="get" action="<?php echo esc_url($shop_filters_url); ?>">
            <div class="shop-filters-form__heading">
                <h2 class="shop-sidebar__title"><?php echo football_shop_is_english()
                    ? esc_html__('Filters', 'football-shop')
                    : esc_html__('Filtry', 'football-shop'); ?></h2>
                <a class="shop-filters-form__clear" href="<?php echo esc_url(
                    $shop_filters_url,
                ); ?>"><?php echo football_shop_is_english()
    ? esc_html__('Clear', 'football-shop')
    : esc_html__('Wyczyść', 'football-shop'); ?></a>
            </div>
            <?php if (
                isset($_GET['orderby'])
            ): ?><input type="hidden" name="orderby" value="<?php echo esc_attr(
    sanitize_key(wp_unslash($_GET['orderby'])),
); ?>"><?php endif; ?>

            <?php if (!is_wp_error($league_terms) && $league_terms): ?>
                <fieldset class="shop-filter-widget">
                    <legend><?php echo football_shop_is_english()
                        ? esc_html__('League', 'football-shop')
                        : esc_html__('Ligi', 'football-shop'); ?></legend>
                    <div class="shop-filter-list">
                        <label class="shop-filter-option"><input type="radio" name="fs_kategoria" value=""<?php checked(
                            '',
                            $selected_category_slug,
                        ); ?>><span><?php echo football_shop_is_english()
    ? esc_html__('All leagues', 'football-shop')
    : esc_html__('Wszystkie ligi', 'football-shop'); ?></span></label>
                        <?php foreach ($league_terms as $league_term): ?>
                            <label class="shop-filter-option"><input type="radio" name="fs_kategoria" value="<?php echo esc_attr(
                                $league_term->slug,
                            ); ?>"<?php checked(
    $league_term->slug,
    $selected_category_slug,
); ?>><span><?php echo esc_html($league_term->name); ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            <?php endif; ?>

            <?php
            // Read the catalogue-wide maximum, independent from active filters.
            global $wpdb;
            $price_ceiling = (float) $wpdb->get_var(
                "SELECT MAX(max_price) FROM {$wpdb->wc_product_meta_lookup}",
            );
            $price_ceiling = $price_ceiling > 0 ? (int) (ceil($price_ceiling / 50) * 50) : 1000;
            $range_minimum =
                $selected_min_price !== '' ? min($price_ceiling, max(0, (int) $selected_min_price)) : 0;
            $range_maximum =
                $selected_max_price !== ''
                    ? min($price_ceiling, max($range_minimum, (int) $selected_max_price))
                    : $price_ceiling;
            ?>
            <fieldset class="shop-filter-widget shop-filter-price" data-price-ceiling="<?php echo esc_attr(
                (string) $price_ceiling,
            ); ?>">
                <legend><?php echo football_shop_is_english()
                    ? esc_html__('Price', 'football-shop')
                    : esc_html__('Cena', 'football-shop'); ?></legend>
                <div class="shop-filter-price__ranges">
                    <span class="shop-filter-price__track" aria-hidden="true"></span>
                    <span class="shop-filter-price__fill" aria-hidden="true"></span>
                    <input class="shop-filter-price__range shop-filter-price__range--min" type="range" min="0" max="<?php echo esc_attr(
                        (string) $price_ceiling,
                    ); ?>" step="10" value="<?php echo esc_attr(
    (string) $range_minimum,
); ?>" aria-label="<?php echo esc_attr(football_shop_is_english() ? 'Minimum price' : 'Cena minimalna'); ?>">
                    <input class="shop-filter-price__range shop-filter-price__range--max" type="range" min="0" max="<?php echo esc_attr(
                        (string) $price_ceiling,
                    ); ?>" step="10" value="<?php echo esc_attr(
    (string) $range_maximum,
); ?>" aria-label="<?php echo esc_attr(football_shop_is_english() ? 'Maximum price' : 'Cena maksymalna'); ?>">
                    <span class="shop-filter-price__handle shop-filter-price__handle--min" aria-hidden="true"></span>
                    <span class="shop-filter-price__handle shop-filter-price__handle--max" aria-hidden="true"></span>
                </div>
                <div class="shop-filter-price__inputs">
                    <label><?php echo football_shop_is_english()
                        ? esc_html__('From', 'football-shop')
                        : esc_html__(
                            'Od',
                            'football-shop',
                        ); ?><input class="shop-filter-price__input--min" type="number" inputmode="decimal" min="0" max="<?php echo esc_attr(
    (string) $price_ceiling,
); ?>" step="10" name="fs_min_price" value="<?php echo esc_attr(
    $selected_min_price,
); ?>" placeholder="0"></label>
                    <label><?php echo football_shop_is_english()
                        ? esc_html__('To', 'football-shop')
                        : esc_html__(
                            'Do',
                            'football-shop',
                        ); ?><input class="shop-filter-price__input--max" type="number" inputmode="decimal" min="0" max="<?php echo esc_attr(
    (string) $price_ceiling,
); ?>" step="10" name="fs_max_price" value="<?php echo esc_attr(
    $selected_max_price,
); ?>" placeholder="<?php echo esc_attr((string) $price_ceiling); ?>"></label>
                </div>
            </fieldset>

            <?php foreach ($filter_attributes as $attribute => $label):

                $taxonomy = wc_attribute_taxonomy_name($attribute);
                $terms = taxonomy_exists($taxonomy)
                    ? get_terms(['taxonomy' => $taxonomy, 'hide_empty' => true])
                    : [];
                $selected_source = $_GET['fs_' . $attribute] ?? ($_GET['filter_' . $attribute] ?? []);
                $selected_terms = array_map(
                    'sanitize_title',
                    is_array($selected_source) ? $selected_source : explode(',', (string) $selected_source),
                );
                if (is_wp_error($terms) || !$terms) {
                    continue;
                }
                ?>
                <fieldset class="shop-filter-widget">
                    <legend><?php echo esc_html($label); ?></legend>
                    <div class="shop-filter-list">
                        <?php foreach ($terms as $term): ?>
                            <label class="shop-filter-option"><input type="checkbox" name="fs_<?php echo esc_attr(
                                $attribute,
                            ); ?>[]" value="<?php echo esc_attr($term->slug); ?>"<?php checked(
    in_array($term->slug, $selected_terms, true),
); ?>><span><?php echo esc_html($term->name); ?></span><small>(<?php echo esc_html(
    (string) $term->count,
); ?>)</small></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            <?php
            endforeach; ?>
            <button class="shop-filters-form__submit" type="submit"><?php echo football_shop_is_english()
                ? esc_html__('Apply filters', 'football-shop')
                : esc_html__('Filtruj', 'football-shop'); ?></button>
        </form>
    </aside>

    <section class="shop-products-content">
        <header class="shop-header">
            <div class="shop-header__title-row">
                <h1 class="shop-title"><?php woocommerce_page_title(); ?></h1>
                <?php if (woocommerce_product_loop()): ?><div class="shop-toolbar"><?php do_action(
    'woocommerce_before_shop_loop',
); ?></div><?php endif; ?>
            </div>
            <?php football_shop_render_search_suggestion(); ?>
            <?php
            $selected_category = $selected_category_slug
                ? get_term_by('slug', $selected_category_slug, 'product_cat')
                : false;
            $active_filter_args = wp_unslash($_GET);
            $remove_filter_url = static function (string $key, ?string $value = null) use (
                $active_filter_args,
                $shop_filters_url,
            ): string {
                $args = $active_filter_args;
                if (null !== $value && isset($args[$key]) && is_array($args[$key])) {
                    $args[$key] = array_values(
                        array_filter($args[$key], static fn($item): bool => (string) $item !== $value),
                    );
                    if (!$args[$key]) {
                        unset($args[$key]);
                    }
                } else {
                    unset($args[$key]);
                }
                return add_query_arg($args, $shop_filters_url);
            };
            $active_filter_chips = [];
            if ($selected_category && !is_wp_error($selected_category)) {
                $active_filter_chips[] = [
                    'label' =>
                        (football_shop_is_english() ? 'League: ' : 'Kategoria: ') . $selected_category->name,
                    'url' => $remove_filter_url('fs_kategoria'),
                ];
            }
            foreach ($filter_attributes as $attribute => $label) {
                $parameter = 'fs_' . $attribute;
                foreach ((array) ($active_filter_args[$parameter] ?? []) as $value) {
                    $term = get_term_by(
                        'slug',
                        sanitize_title((string) $value),
                        wc_attribute_taxonomy_name($attribute),
                    );
                    if ($term && !is_wp_error($term)) {
                        $active_filter_chips[] = [
                            'label' => $label . ': ' . $term->name,
                            'url' => $remove_filter_url($parameter, (string) $value),
                        ];
                    }
                }
            }
            if ($selected_min_price !== '') {
                $active_filter_chips[] = [
                    'label' =>
                        (football_shop_is_english() ? 'From: ' : 'Od: ') .
                        wp_strip_all_tags(wc_price((float) $selected_min_price)),
                    'url' => $remove_filter_url('fs_min_price'),
                ];
            }
            if ($selected_max_price !== '') {
                $active_filter_chips[] = [
                    'label' =>
                        (football_shop_is_english() ? 'To: ' : 'Do: ') .
                        wp_strip_all_tags(wc_price((float) $selected_max_price)),
                    'url' => $remove_filter_url('fs_max_price'),
                ];
            }
            ?>
            <?php if ($active_filter_chips): ?>
                <div class="shop-active-filters" aria-label="<?php echo esc_attr(
                    football_shop_is_english() ? 'Active filters' : 'Aktywne filtry',
                ); ?>">
                    <span class="shop-active-filters__label"><?php echo football_shop_is_english()
                        ? esc_html__('Active filters:', 'football-shop')
                        : esc_html__('Aktywne filtry:', 'football-shop'); ?></span>
                    <?php foreach ($active_filter_chips as $chip): ?>
                        <a href="<?php echo esc_url(
                            $chip['url'],
                        ); ?>" class="shop-active-filter"><span><?php echo esc_html(
    $chip['label'],
); ?></span><b aria-hidden="true">×</b><span class="screen-reader-text"><?php echo esc_html(
    football_shop_is_english() ? 'Remove filter' : 'Usuń filtr',
); ?></span></a>
                    <?php endforeach; ?>
                    <a class="shop-active-filters__clear" href="<?php echo esc_url(
                        $shop_filters_url,
                    ); ?>"><?php echo football_shop_is_english()
    ? esc_html__('Clear all', 'football-shop')
    : esc_html__('Wyczyść wszystkie', 'football-shop'); ?></a>
                </div>
            <?php endif; ?>
        </header>

        <?php if (woocommerce_product_loop()): ?>
            <ul class="products grid grid-3-cols">
                <?php while (have_posts()):
                    the_post();
                    wc_get_template_part('content', 'product');
                endwhile; ?>
            </ul>
            <div class="shop-pagination"><?php do_action('woocommerce_after_shop_loop'); ?></div>
        <?php else: ?>
            <?php do_action('woocommerce_no_products_found'); ?>
        <?php endif; ?>
    </section>
</div>
<?php
do_action('woocommerce_after_main_content');
get_footer();
