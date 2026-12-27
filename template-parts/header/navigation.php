<?php
if (!defined('ABSPATH')) {
    exit();
}

$cart_count = 0;
$cart_total = '';
if (class_exists('WooCommerce') && WC()->cart) {
    $cart_count = WC()->cart->get_cart_contents_count();
    $cart_total = WC()->cart->get_cart_subtotal();
}

$myaccount_url = class_exists('WooCommerce')
    ? get_permalink(get_option('woocommerce_myaccount_page_id'))
    : wp_login_url();
$store_home_url = function_exists('football_shop_english_store_url')
    ? football_shop_english_store_url('shop')
    : '';
$store_home_url = $store_home_url ?: home_url('/');
$is_english = function_exists('football_shop_is_english') && football_shop_is_english();
$is_demo_account_preview =
    function_exists('football_shop_is_demo_account_preview') && football_shop_is_demo_account_preview();
$account_label = $is_demo_account_preview
    ? ($is_english
        ? 'Customer panel'
        : 'Panel klienta')
    : (is_user_logged_in()
        ? ($is_english
            ? 'Account'
            : 'Konto')
        : ($is_english
            ? 'Sign in'
            : 'Zaloguj się'));
$account_aria_label = $is_demo_account_preview
    ? ($is_english
        ? 'Open the customer-panel preview'
        : 'Otwórz podgląd panelu klienta')
    : ($is_english
        ? (is_user_logged_in()
            ? 'Account'
            : 'Sign in to your account')
        : (is_user_logged_in()
            ? 'Konto użytkownika'
            : 'Zaloguj się do konta'));
$cart_aria_label = $is_english ? 'Open cart' : 'Otwórz koszyk';
?>

<!-- 1. Górny pasek nagłówka (Narzędzia | Logo | Konto i Koszyk) -->
<div class="header-main-bar">
    <div class="container header-main-bar__inner">

        <!-- Lewa sekcja: Szukajka, Waluta, Wybór Języka -->
        <div class="header-tools-left">
            <button type="button" class="header-search-btn" aria-label="<?php esc_attr_e(
                'Otwórz wyszukiwarkę',
                'football-shop',
            ); ?>" aria-expanded="false" aria-controls="site-search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>

            <span class="header-meta-item" aria-label="<?php esc_attr_e(
                'Waluta: polski złoty',
                'football-shop',
            ); ?>">PLN</span>
            <?php
            $pl_language_url = football_shop_language_url('pl');
            $en_language_url = football_shop_language_url('en');
            if (football_shop_is_english() && str_contains($pl_language_url, '/en/home-2/')) {
                $pl_language_url = home_url('/');
            }
            ?>
            <nav class="header-language" aria-label="<?php esc_attr_e('Wybór języka', 'football-shop'); ?>">
                <?php if ($pl_language_url): ?><a href="<?php echo esc_url(
    $pl_language_url,
); ?>" lang="pl"<?php echo football_shop_current_language() === 'pl'
    ? ' aria-current="true"'
    : ''; ?>>PL</a><?php endif; ?>
                <?php if (
                    $pl_language_url &&
                    $en_language_url
                ): ?><span aria-hidden="true">/</span><?php endif; ?>
                <?php if ($en_language_url): ?><a href="<?php echo esc_url(
    $en_language_url,
); ?>" lang="en"<?php echo football_shop_current_language() === 'en'
    ? ' aria-current="true"'
    : ''; ?>>EN</a><?php endif; ?>
            </nav>
        </div>

        <!-- Środkowa sekcja: Wyśrodkowane Logo -->
        <div class="site-branding">
            <?php if (has_custom_logo()): ?>
                <?php
                $custom_logo = get_custom_logo();
                echo wp_kses_post(
                    (string) preg_replace(
                        '/href="[^"]*"/',
                        'href="' . esc_url($store_home_url) . '"',
                        $custom_logo,
                        1,
                    ),
                );
                ?>
            <?php else: ?>
                <a href="<?php echo esc_url($store_home_url); ?>" class="site-logo">
                    Football<span>Shirts</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Prawa sekcja: Logowanie / Konto + Mini-Koszyk -->
        <div class="header-tools-right">
            <a href="<?php echo esc_url(
                $myaccount_url,
            ); ?>" class="header-account-link" aria-label="<?php echo esc_attr($account_aria_label); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span><?php echo esc_html($account_label); ?></span>
            </a>

            <?php if (class_exists('WooCommerce')): ?>
                <!-- Przycisk wysuwanego koszyka -->
                <div class="header-cart-wrapper">
                    <button type="button" class="cart-icon cart-drawer-toggle" id="shop-cart-toggle" aria-labelledby="shop-cart-toggle shop-cart-count" aria-controls="football-shop-cart-drawer" aria-expanded="false" aria-label="<?php echo esc_attr(
                        $cart_aria_label,
                    ); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span id="shop-cart-count"><span class="cart-icon__count"><?php echo esc_html((string) $cart_count); ?></span></span>
                    </button>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php if (class_exists('WooCommerce')): ?>
    <?php football_shop_render_cart_drawer(); ?>
<?php endif; ?>

<div id="site-search" class="site-search" hidden>
    <div class="container site-search__inner">
        <?php echo get_product_search_form(false); ?>
    </div>
</div>

<!-- 2. Dolny pasek nagłówka (Wyśrodkowane Menu Główne) -->
<div class="header-nav-bar">
    <div class="container">
        <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="site-primary-navigation">
            <span class="mobile-menu-toggle__icon" aria-hidden="true"><i></i><i></i><i></i></span>
            <span><?php esc_html_e('Menu', 'football-shop'); ?></span>
        </button>
        <nav id="site-primary-navigation" class="main-navigation" aria-label="<?php echo esc_attr(
            football_shop_is_english() ? 'Main menu' : 'Menu główne',
        ); ?>">
            <?php if (football_shop_has_usable_primary_menu()) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'menu_class' => 'main-menu',
                    'container' => false,
                    'fallback_cb' => false,
                ]);
            } else {
                football_shop_render_default_primary_menu();
            } ?>
        </nav>
    </div>
</div>
