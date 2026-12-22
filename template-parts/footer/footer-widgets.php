<?php
if (!defined('ABSPATH')) {
    exit();
}

$phone = get_option('football_shop_company_phone', '');
$email = get_option('football_shop_company_email', '');
$address = get_option('football_shop_company_address', '');
$is_english = football_shop_is_english();
$copy = static fn(string $pl, string $en): string => $is_english ? $en : $pl;
$shop_url = football_shop_english_store_url('shop') ?: home_url('/');
$account_url = class_exists('WooCommerce')
    ? get_permalink((int) get_option('woocommerce_myaccount_page_id'))
    : wp_login_url();
$footer_items = [
    [$copy('Sklep', 'Shop'), $shop_url],
    [$copy('Koszyk', 'Cart'), class_exists('WooCommerce') ? wc_get_cart_url() : $shop_url],
    [$copy('Moje konto', 'My account'), $account_url],
];
$legal_labels = [
    'regulamin' => $copy('Regulamin', 'Terms and conditions'),
    'polityka-prywatnosci' => $copy('Polityka prywatności', 'Privacy policy'),
    'zwroty-i-reklamacje' => $copy('Zwroty i reklamacje', 'Returns and complaints'),
    'dostawa-i-platnosci' => $copy('Dostawa i płatności', 'Delivery and payments'),
];
?>
<div class="container">
    <div class="footer-widgets">
        <div class="footer-column">
            <h2>Football Shirts</h2>
            <p><?php echo esc_html(
       $copy(
           'Oryginalne i retro koszulki piłkarskie dla kolekcjonerów i kibiców.',
           'Original and retro football shirts for collectors and fans.',
       ),
   ); ?></p>
        </div>
        <div class="footer-column">
            <h2><?php echo esc_html($copy('Nawigacja', 'Navigation')); ?></h2>
            <ul>
                <?php foreach ($footer_items as [$label, $url]): ?>
                    <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-column">
            <h2><?php echo esc_html($copy('Informacje', 'Information')); ?></h2>
            <ul>
                <?php foreach ($legal_labels as $slug => $label): ?>
                    <?php $page = get_page_by_path($slug); ?>
                    <?php if ($page): ?><li><a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html(
    $label,
); ?></a></li><?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-column">
            <h2><?php echo esc_html($copy('Kontakt', 'Contact')); ?></h2>
            <ul>
                <?php if ($address): ?><li><?php echo esc_html($address); ?></li><?php endif; ?>
                <?php if ($phone): ?><li><a href="tel:<?php echo esc_attr(
    preg_replace('/[^0-9+]/', '', $phone),
); ?>"><?php echo esc_html($phone); ?></a></li><?php endif; ?>
                <?php if ($email): ?><li><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html(
    $email,
); ?></a></li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
