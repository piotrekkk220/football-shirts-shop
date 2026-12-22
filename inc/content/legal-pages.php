<?php
defined('ABSPATH') || exit();

function football_shop_legal_pages(): array {
    return [
        'regulamin' => __('Regulamin', 'football-shop'),
        'polityka-prywatnosci' => __('Polityka prywatności', 'football-shop'),
        'zwroty-i-reklamacje' => __('Zwroty i reklamacje', 'football-shop'),
        'dostawa-i-platnosci' => __('Dostawa i płatności', 'football-shop'),
    ];
}

/** Adds a short, consistent portfolio disclosure to non-privacy legal pages. */
function football_shop_append_demo_legal_information(string $content): string {
    if (is_admin() || !is_page()) {
        return $content;
    }

    $slug = (string) get_post_field('post_name', get_queried_object_id());
    if (in_array($slug, ['polityka-prywatnosci', 'privacy-policy'], true)) {
        return $content;
    }

    $is_english = function_exists('football_shop_is_english') && football_shop_is_english();
    $notice = $is_english
        ? '<section class="legal-page__demo-notice"><h2>Demonstration only</h2><p><strong>FootballShirts is a portfolio demonstration.</strong> It is not an active store and does not create orders, collect payments, arrange delivery or change stock.</p></section>'
        : '<section class="legal-page__demo-notice"><h2>Charakter demonstracyjny</h2><p><strong>FootballShirts jest projektem demonstracyjnym do portfolio.</strong> Nie jest aktywnym sklepem i nie tworzy zamówień, nie pobiera płatności, nie realizuje dostaw ani nie zmienia stanu magazynowego.</p></section>';

    $demo_slugs = [
        'regulamin',
        'terms-and-conditions',
        'zwroty-i-reklamacje',
        'returns-and-complaints',
        'dostawa-i-platnosci',
        'delivery-and-payments',
    ];
    return in_array($slug, $demo_slugs, true) ? $content . $notice : $content;
}
add_filter('the_content', 'football_shop_append_demo_legal_information', 30);
