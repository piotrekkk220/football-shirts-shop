<?php
defined('ABSPATH') || exit();

function football_shop_commerce_page_header(string $eyebrow, string $title, string $description): string {
    return sprintf(
        '<header class="football-shop-cart-header"><p class="football-shop-cart-header__eyebrow">%1$s</p><h1>%2$s</h1><p>%3$s</p></header>',
        esc_html($eyebrow),
        esc_html($title),
        esc_html($description),
    );
}
function football_shop_commerce_copy(string $pl, string $en): string {
    return football_shop_is_english() ? $en : $pl;
}

function football_shop_render_localized_commerce_pages(string $content): string {
    if (is_admin() || !class_exists('WooCommerce')) {
        return $content;
    }
    if (football_shop_local_checkout() && is_account_page()) {
        return football_shop_commerce_page_header(
            'FootballShirts',
            football_shop_commerce_copy('Moje konto', 'My account'),
            football_shop_commerce_copy(
                'Użyj testowego adresu e-mail. Wiadomości znajdziesz w Mailpit.',
                'Use a test email address. Check Mailpit for messages.',
            ),
        ) . $content;
    }
    if (football_shop_local_checkout() && is_checkout()) {
        if (is_order_received_page()) {
            return $content;
        }
        return football_shop_commerce_page_header(
            'FootballShirts',
            football_shop_commerce_copy('Zamówienie testowe', 'Test order'),
            football_shop_commerce_copy(
                'Zapisujemy zamówienie testowe. Pola adresowe możesz zostawić puste. Zaloguj się przed zakupem, aby zobaczyć go w historii konta.',
                'Test orders are saved. Leave address fields blank. Sign in before ordering to see your purchase in your account.',
            ),
        ) . $content;
    }
    $is_order_received =
        is_order_received_page() ||
        (function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received')) ||
        (bool) get_query_var('order-received');
    if (is_checkout() && !$is_order_received) {
        return football_shop_commerce_page_header(
            football_shop_commerce_copy('Finalizacja', 'Checkout'),
            football_shop_commerce_copy('Zamówienie', 'Checkout'),
            football_shop_commerce_copy(
                'Uzupełnij dane demonstracyjnego zamówienia.',
                'Complete the demonstration order details.',
            ),
        ) . do_shortcode('[woocommerce_checkout]');
    }
    if (is_cart()) {
        return football_shop_commerce_page_header(
            'FootballShirts',
            football_shop_commerce_copy('Twój koszyk', 'Your cart'),
            football_shop_commerce_copy(
                'Sprawdź wybrane koszulki przed przejściem do demonstracyjnej finalizacji.',
                'Review the selected football shirts before proceeding to the demonstration checkout.',
            ),
        ) . (football_shop_local_checkout() ? $content : do_shortcode('[woocommerce_cart]'));
    }
    if (is_account_page()) {
        return football_shop_commerce_page_header(
            'FootballShirts',
            football_shop_commerce_copy('Moje konto', 'My account'),
            football_shop_commerce_copy(
                'Otwórz bezstanowy podgląd panelu klienta.',
                'Open the stateless customer-panel preview.',
            ),
        ) . do_shortcode('[woocommerce_my_account]');
    }
    return $content;
}
add_filter('the_content', 'football_shop_render_localized_commerce_pages', 20);
function football_shop_front_page_title(string $title): string {
    $is_store_home =
        is_front_page() || (function_exists('football_shop_is_store_home') && football_shop_is_store_home());
    if (!$is_store_home) {
        return $title;
    }
    return football_shop_is_english() ? 'Shop' : __('Sklep', 'football-shop');
}
add_filter('woocommerce_page_title', 'football_shop_front_page_title');
function football_shop_document_title_parts(array $parts): array {
    if (function_exists('football_shop_is_english') && football_shop_is_english() && is_front_page()) {
        $parts['title'] = 'FootballShirts – Football shirts for fans and collectors.';
        $parts['tagline'] = '';
    } elseif (is_checkout()) {
        $parts['title'] = __('Zamówienie', 'football-shop');
    } elseif (is_cart()) {
        $parts['title'] = __('Koszyk', 'football-shop');
    } elseif (is_account_page()) {
        $parts['title'] = __('Moje konto', 'football-shop');
    }
    return $parts;
}
add_filter('document_title_parts', 'football_shop_document_title_parts');
