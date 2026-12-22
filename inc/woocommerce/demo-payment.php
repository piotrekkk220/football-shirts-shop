<?php
defined('ABSPATH') || exit();

// Restrict order creation to the local development site.
function football_shop_local_checkout(): bool {
    return wp_get_environment_type() === 'local' &&
        get_option('home') === 'http://football-shirts-shop.local';
}

/**
 * Public portfolio pages must not create orders. Local checkout removes this hook.
 */
function football_shop_block_demo_checkout_submission(): void {
    if (function_exists('wc_add_notice')) {
        wc_add_notice(
            football_shop_demo_text(
                'To jest demonstracja. Potwierdzenie jest wyświetlane tylko na tej stronie — zamówienie, płatność i wysyłka nie są tworzone.',
                'This is a demonstration. Confirmation is shown only on this page — no order, payment or shipment is created.',
            ),
            'error',
        );
    }
}
add_action('woocommerce_checkout_process', 'football_shop_block_demo_checkout_submission', 1);

/** A second, global safeguard: demo orders can never reduce catalogue stock. */
function football_shop_prevent_demo_stock_reduction(bool $can_reduce, $order = null): bool {
    return false;
}
add_filter(
    'woocommerce_can_reduce_order_stock',
    'football_shop_prevent_demo_stock_reduction',
    PHP_INT_MAX,
    2,
);

/**
 * Only explicitly marked orders from the local checkout can be simulated.
 */
function football_shop_register_demo_visa_gateway(array $gateways): array {
    $gateways[] = 'Football_Shop_Visa_Demo_Gateway';
    return $gateways;
}
add_filter('woocommerce_payment_gateways', 'football_shop_register_demo_visa_gateway');

if (class_exists('WC_Payment_Gateway')) {
    final class Football_Shop_Visa_Demo_Gateway extends WC_Payment_Gateway {
        public function __construct() {
            $this->id = 'football_shop_visa_demo';
            $this->method_title = __('Visa (demo)', 'football-shop');
            $this->method_description = __(
                'Visual demonstration only — no card details or payment are accepted.',
                'football-shop',
            );
            $this->has_fields = false;
            $this->supports = ['products'];
            $this->title = __('Visa (demo)', 'football-shop');
            $this->description = __(
                'Demonstration payment method. Do not enter card details; no payment is processed.',
                'football-shop',
            );
            $this->enabled = 'yes';
            if (football_shop_local_checkout()) {
                $this->title = football_shop_demo_text('Płatność testowa', 'Test payment');
                $this->description = football_shop_demo_text(
                    'Symulacja bez obciążania karty i bez wysyłki.',
                    'No charge or shipment.',
                );
            }
        }

        public function is_available(): bool {
            return !is_admin() && parent::is_available();
        }

        public function process_payment($order_id): array {
            $order = wc_get_order($order_id);
            if (
                football_shop_local_checkout() &&
                $order &&
                $order->get_meta('_football_shop_test') === 'yes' &&
                $order->get_payment_method() === $this->id &&
                $order->needs_payment() &&
                $order->payment_complete('demo-' . $order->get_id())
            ) {
                WC()->cart->empty_cart();
                return ['result' => 'success', 'redirect' => $this->get_return_url($order)];
            }
            wc_add_notice(
                football_shop_demo_text(
                    'Płatności są wyłączone w tej demonstracji.',
                    'Payments are disabled in this demonstration.',
                ),
                'error',
            );
            return ['result' => 'failure'];
        }
    }
}
