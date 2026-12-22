<?php
if (!defined('ABSPATH')) {
    exit();
}

$shipping_info = get_option(
    'football_shop_company_shipping_info',
    'Darmowa dostawa od 300 zł | Wysyłka w 24h',
);
$shipping_info = football_shop_translate_store_setting($shipping_info);
$phone = get_option('football_shop_company_phone', '');
$is_english = football_shop_is_english();
?>

<div class="top-bar">
    <div class="container">
        <p class="top-bar__text">
            <?php echo esc_html($shipping_info); ?>
            <?php if ($phone): ?>
                <span class="top-bar__phone"> | <?php esc_html_e(
                    'Infolinia',
                    'football-shop',
                ); ?>: <a href="tel:<?php echo esc_attr(
    preg_replace('/[^0-9+]/', '', $phone),
); ?>"><?php echo esc_html($phone); ?></a></span>
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="site-demo-banner" role="status">
    <div class="container site-demo-banner__inner">
        <strong><?php echo esc_html(
            $is_english ? 'Portfolio demonstration' : 'Projekt demonstracyjny',
        ); ?></strong>
        <span><?php echo esc_html(
            $is_english ? 'Orders and payments are simulated.' : 'Zamówienia i płatności są symulowane.',
        ); ?></span>
    </div>
</div>
