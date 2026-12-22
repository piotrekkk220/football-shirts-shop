<?php
/**
 * Role-aware account dashboard.
 *
 * @var WP_User $current_user
 */

defined('ABSPATH') || exit();

$current_user = wp_get_current_user();
$is_store_admin = current_user_can('manage_woocommerce');

if ($is_store_admin): ?>
    <section class="account-dashboard account-dashboard--admin">
        <header class="account-dashboard__header">
            <p class="account-dashboard__eyebrow"><?php esc_html_e(
                'Administracja sklepu',
                'football-shop',
            ); ?></p>
            <h1><?php echo esc_html(
                sprintf(__('Cześć, %s', 'football-shop'), $current_user->display_name),
            ); ?></h1>
            <p><?php esc_html_e(
                'To konto zarządza sklepem. Zamówienia klientów i produkty obsługujesz w panelu administracyjnym.',
                'football-shop',
            ); ?></p>
        </header>

        <div class="account-dashboard__grid">
            <a class="account-dashboard__card" href="<?php echo esc_url(admin_url()); ?>">
                <span><?php esc_html_e('Panel WordPress', 'football-shop'); ?></span>
                <strong aria-hidden="true">→</strong>
                <small><?php esc_html_e('Ustawienia i zarządzanie stroną', 'football-shop'); ?></small>
            </a>
            <a class="account-dashboard__card" href="<?php echo esc_url(
                admin_url('edit.php?post_type=shop_order'),
            ); ?>">
                <span><?php esc_html_e('Zamówienia sklepu', 'football-shop'); ?></span>
                <strong aria-hidden="true">→</strong>
                <small><?php esc_html_e('Obsługa wszystkich zamówień', 'football-shop'); ?></small>
            </a>
            <a class="account-dashboard__card" href="<?php echo esc_url(
                admin_url('edit.php?post_type=product'),
            ); ?>">
                <span><?php esc_html_e('Produkty', 'football-shop'); ?></span>
                <strong aria-hidden="true">→</strong>
                <small><?php esc_html_e('Dodawanie i edycja oferty', 'football-shop'); ?></small>
            </a>
        </div>

        <section class="account-dashboard__admin-note">
            <h2><?php esc_html_e('Konto administratora', 'football-shop'); ?></h2>
            <p><?php esc_html_e(
                'Widok klienta nie pokazuje tu historii zakupów, ponieważ zamówienia są zarządzane centralnie w panelu sklepu.',
                'football-shop',
            ); ?></p>
            <a class="button" href="<?php echo esc_url(
                get_edit_user_link($current_user->ID),
            ); ?>"><?php esc_html_e('Edytuj profil administratora', 'football-shop'); ?></a>
        </section>
    </section>
    <?php return;endif;

$orders = wc_get_orders([
    'customer_id' => $current_user->ID,
    'limit' => 5,
    'orderby' => 'date',
    'order' => 'DESC',
]);
$order_count = wc_get_customer_order_count($current_user->ID);
$pending_count = count(
    array_filter($orders, static function (WC_Order $order): bool {
        return $order->has_status(['pending', 'on-hold', 'failed']);
    }),
);
?>
<section class="account-dashboard">
    <header class="account-dashboard__header">
        <p class="account-dashboard__eyebrow"><?php esc_html_e('Twoje konto', 'football-shop'); ?></p>
        <h1><?php echo esc_html(
            sprintf(__('Cześć, %s', 'football-shop'), $current_user->display_name),
        ); ?></h1>
        <p><?php echo esc_html(
            football_shop_demo_text(
                'Tutaj sprawdzisz historię i status swoich zamówień testowych.',
                'Review your test orders and their status here.',
            ),
        ); ?></p>
    </header>

    <div class="account-dashboard__grid">
        <a class="account-dashboard__card" href="<?php echo esc_url(
            wc_get_account_endpoint_url('orders'),
        ); ?>">
            <span><?php esc_html_e('Zamówienia', 'football-shop'); ?></span>
            <strong><?php echo esc_html((string) $order_count); ?></strong>
            <small><?php esc_html_e('Historia zakupów', 'football-shop'); ?></small>
        </a>
        <a class="account-dashboard__card" href="<?php echo esc_url(
            wc_get_account_endpoint_url('orders'),
        ); ?>">
            <span><?php esc_html_e('Do opłacenia', 'football-shop'); ?></span>
            <strong><?php echo esc_html((string) $pending_count); ?></strong>
            <small><?php esc_html_e('Zamówienia oczekujące', 'football-shop'); ?></small>
        </a>
        <div class="account-dashboard__card" aria-label="<?php echo esc_attr(
            football_shop_demo_text('Tryb testowy', 'Test mode'),
        ); ?>">
            <span><?php echo esc_html(
                football_shop_demo_text('Tryb demonstracyjny', 'Demonstration mode'),
            ); ?></span>
            <strong aria-hidden="true">✓</strong>
            <small><?php echo esc_html(
                football_shop_demo_text(
                    'Płatności i dostawy są symulowane.',
                    'Payments and deliveries are simulated.',
                ),
            ); ?></small>
        </div>
    </div>

    <section class="account-dashboard__recent">
        <div class="account-dashboard__section-heading">
            <h2><?php esc_html_e('Ostatnie zamówienia', 'football-shop'); ?></h2>
            <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>"><?php esc_html_e(
    'Zobacz wszystkie',
    'football-shop',
); ?></a>
        </div>
        <?php if ($orders): ?>
            <ul class="account-dashboard__orders">
                <?php foreach ($orders as $order): ?>
                    <li>
                        <a href="<?php echo esc_url($order->get_view_order_url()); ?>">
                            <span>#<?php echo esc_html($order->get_order_number()); ?></span>
                            <span><?php echo esc_html(
                                wc_format_datetime($order->get_date_created()),
                            ); ?></span>
                            <strong><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
                            <em><?php echo esc_html(wc_get_order_status_name($order->get_status())); ?></em>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="account-dashboard__empty"><?php esc_html_e(
                'Nie masz jeszcze żadnych zamówień.',
                'football-shop',
            ); ?></p>
        <?php endif; ?>
    </section>
</section>
