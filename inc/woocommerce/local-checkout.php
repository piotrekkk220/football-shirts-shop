<?php
defined('ABSPATH') || exit();

// Only the local installation may persist simulated purchases.
if (!football_shop_local_checkout()) {
    return;
}

// Replace block markup before WordPress renders it, so each form runs only once.
add_filter(
    'the_content',
    static function ($content) {
        if (is_admin() || !is_main_query() || !in_the_loop()) {
            return $content;
        }
        if (is_cart()) {
            return '[woocommerce_cart]';
        }
        if (is_checkout()) {
            return '[woocommerce_checkout]';
        }
        return $content;
    },
    8,
);

remove_action('woocommerce_checkout_process', 'football_shop_block_demo_checkout_submission', 1);
remove_action('woocommerce_after_checkout_form', 'football_shop_render_demo_checkout_confirmation', 20);
remove_action('template_redirect', 'football_shop_handle_demo_account_login', 0);
remove_filter('the_content', 'football_shop_render_demo_account_preview', 30);
remove_filter(
    'pre_option_woocommerce_enable_myaccount_registration',
    'football_shop_disable_demo_account_registration',
);
remove_filter('woocommerce_process_registration_errors', 'football_shop_block_demo_registration', 1);
remove_filter('woocommerce_order_button_text', 'football_shop_demo_checkout_button_text');
remove_action('woocommerce_before_checkout_form', 'football_shop_demo_checkout_notice', 5);
remove_action('woocommerce_cart_totals_before_order_total', 'football_shop_render_demo_free_shipping_row');
remove_action('woocommerce_review_order_before_order_total', 'football_shop_render_demo_free_shipping_row');

add_filter('pre_option_woocommerce_registration_generate_password', static fn() => 'no');
add_filter('woocommerce_registration_auth_new_customer', '__return_false');
add_filter('pre_option_woocommerce_enable_signup_and_login_from_checkout', static fn() => 'no');
add_action('woocommerce_created_customer', static function () {
    wc_add_notice(
        football_shop_demo_text(
            'Potwierdź konto przez link w wiadomości w Mailpit.',
            'Confirm your account using the link in Mailpit.',
        ),
        'notice',
    );
});
add_filter('woocommerce_available_payment_gateways', static function ($gateways) {
    return array_intersect_key($gateways, ['football_shop_visa_demo' => true]);
});
add_filter(
    'woocommerce_order_button_text',
    static fn() => football_shop_demo_text('Zapłać testowo', 'Simulate payment'),
);
add_filter('woocommerce_checkout_update_customer_data', '__return_false');
add_filter(
    'woocommerce_checkout_posted_data',
    static function ($data) {
        // The existing demo filter discards all typed address fields first.
        $data['billing_country'] = $data['shipping_country'] = 'PL';
        $data['billing_email'] = is_user_logged_in()
            ? wp_get_current_user()->user_email
            : 'guest@example.test';
        return $data;
    },
    1000,
);
add_action('woocommerce_checkout_create_order', static function ($order) {
    $order->update_meta_data('_football_shop_test', 'yes');
    $order->set_customer_ip_address('');
    $order->set_customer_user_agent('');
});
add_action('woocommerce_thankyou', static function () {
    wc_print_notice(
        football_shop_demo_text(
            'Zamówienie testowe. Nie pobrano pieniędzy i nie będzie wysyłki.',
            'Test order. No charge or shipment.',
        ),
        'notice',
    );
});
add_filter(
    'the_content',
    static function ($content) {
        if (is_admin() || !is_page(['polityka-prywatnosci', 'privacy-policy'])) {
            return $content;
        }
        return '<p>' .
            esc_html(
                football_shop_demo_text(
                    'Lokalny sklep testowy. Używaj fikcyjnych danych. WordPress zapisuje konto i e-mail, a WooCommerce historię testowych zamówień. Pola adresowe są pomijane przy zapisie zamówienia. Sesja koszyka i logowanie korzystają z cookies. Wiadomości trafiają do lokalnej skrzynki Mailpit. Płatności i dostawy są symulowane.',
                    'Local test shop. Use fictional details. WordPress stores your account and email. WooCommerce stores test orders without the entered address. Cart and login use cookies. Mail goes to local Mailpit. Payments and deliveries are simulated.',
                ),
            ) .
            '</p>';
    },
    PHP_INT_MAX,
);
