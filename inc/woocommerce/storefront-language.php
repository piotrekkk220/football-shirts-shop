<?php
defined('ABSPATH') || exit();

/** English labels for product data stored as shared WooCommerce terms or custom attribute values. */
function football_shop_translate_product_value(string $value): string {
    if (!football_shop_is_english()) {
        return $value;
    }
    $translations = [
        'Japonia' => 'Japan',
        'Francja' => 'France',
        'Polska' => 'Poland',
        'Niemcy' => 'Germany',
        'Włochy' => 'Italy',
        'Hiszpania' => 'Spain',
        'Anglia' => 'England',
        'Brazylia' => 'Brazil',
        'Argentyna' => 'Argentina',
        'Holandia' => 'Netherlands',
        'Portugalia' => 'Portugal',
        'Belgia' => 'Belgium',
        'Chorwacja' => 'Croatia',
        'Szwecja' => 'Sweden',
        'Szkocja' => 'Scotland',
        'Reprezentacja narodowa' => 'National team',
        'Doskonały' => 'Excellent',
        'Bardzo dobry' => 'Very good',
        'Dobry' => 'Good',
        'Nowy' => 'New',
        'Azja' => 'Asia',
        'Europa' => 'Europe',
        'Ameryka Południowa' => 'South America',
        'Ameryka Północna' => 'North America',
        'Kurtki/bluzy/trening' => 'Jackets, sweatshirts and training wear',

        'Bośnia i Hercegowina' => 'Bosnia and Herzegovina',
        'Kolumbia' => 'Colombia',
        'Meksyk' => 'Mexico',
        'Republika Południowej Afryki' => 'South Africa',
        'Słowenia' => 'Slovenia',
        'Węgry' => 'Hungary',
        'Atletico Madryt' => 'Atletico Madrid',
        'FC Bayern Monachium' => 'FC Bayern Munich',
        'Inter Mediolan' => 'Inter Milan',
        'Olympique Marsylia' => 'Olympique Marseille',
        'Rapid Wiedeń' => 'Rapid Vienna',
        'Real Madryt' => 'Real Madrid',
        'Villareal CF' => 'Villarreal CF',
        'Afryka' => 'Africa',
        'Ameryka Środkowa i Północna' => 'Central and North America',
        'Austria i Szwajcaria' => 'Austria and Switzerland',
        'KOSZULKI MŁODZIEŻOWE' => 'YOUTH SHIRTS',
        'POLSCY PIŁKARZE' => 'POLISH PLAYERS',
        'Pozostałe' => 'Other',
        'Pozostałe kluby angielskie' => 'Other English clubs',
        'Pozostałe kluby francuskie' => 'Other French clubs',
        'Pozostałe kluby hiszpańskie' => 'Other Spanish clubs',
        'Pozostałe kluby niemieckie' => 'Other German clubs',
        'Pozostałe kluby włoskie' => 'Other Italian clubs',
        'Rosja' => 'Russia',
        'Skandynawia' => 'Scandinavia',
        'Ligi' => 'Leagues',
        'Koszulki' => 'Shirts',
    ];
    if (isset($translations[$value])) {
        return $translations[$value];
    }
    return football_shop_translate_condition_description($value);
}

function football_shop_translate_store_term(WP_Term $term, string $taxonomy): WP_Term {
    if (football_shop_is_english()) {
        $term->name = football_shop_translate_product_value($term->name);
    }
    return $term;
}
add_filter('get_term', 'football_shop_translate_store_term', 20, 2);

function football_shop_english_store_url(string $page): string {
    $is_english_storefront = function_exists('football_shop_is_english_storefront_request')
        ? football_shop_is_english_storefront_request()
        : football_shop_is_english();
    if (!$is_english_storefront || !function_exists('pll_get_post')) {
        return '';
    }
    if ($page === 'shop') {
        return home_url('/en/');
    }
    $polish_id = (int) wc_get_page_id($page);
    $english_id = $polish_id > 0 ? (int) pll_get_post($polish_id, 'en') : 0;
    $routes = function_exists('football_shop_english_page_routes') ? football_shop_english_page_routes() : [];
    return $english_id && isset($routes[$english_id]) ? home_url('/en/' . $routes[$english_id] . '/') : '';
}

function football_shop_keep_cart_url_in_current_language(string $url): string {
    return football_shop_english_store_url('cart') ?: $url;
}
add_filter('woocommerce_get_cart_url', 'football_shop_keep_cart_url_in_current_language');

function football_shop_keep_checkout_url_in_current_language(string $url): string {
    return football_shop_english_store_url('checkout') ?: $url;
}
add_filter('woocommerce_get_checkout_url', 'football_shop_keep_checkout_url_in_current_language');

function football_shop_keep_shop_url_in_current_language(string $url): string {
    return football_shop_english_store_url('shop') ?: $url;
}
add_filter('woocommerce_get_shop_page_permalink', 'football_shop_keep_shop_url_in_current_language');

function football_shop_translate_woocommerce_page_link(
    string $url,
    int $post_id,
    bool $sample = false,
): string {
    if (!football_shop_is_english() || !function_exists('pll_get_post')) {
        return $url;
    }
    $english_id = (int) pll_get_post($post_id, 'en');
    $routes = function_exists('football_shop_english_page_routes') ? football_shop_english_page_routes() : [];
    if ($english_id && isset($routes[$english_id])) {
        $path = $routes[$english_id] === '' ? '/en/' : '/en/' . $routes[$english_id] . '/';
        return home_url($path);
    }
    return $url;
}
add_filter('page_link', 'football_shop_translate_woocommerce_page_link', 40, 3);

/**
 * Keep WooCommerce cart item keys untouched. Rebuilding them while a session is loading
 * makes WooCommerce persist an empty cart on the next request. Products therefore stay in
 * the language in which they were added; URLs and surrounding storefront copy still follow
 * the currently selected language.
 */
function football_shop_sync_cart_products_to_current_language(WC_Cart $cart): void {
    return;
}

function football_shop_translate_related_product_ids(
    array $product_ids,
    int $product_id,
    array $args,
): array {
    if (!football_shop_is_english() || !function_exists('pll_get_post')) {
        return $product_ids;
    }
    $translated = [];
    foreach ($product_ids as $id) {
        $english_id = (int) pll_get_post((int) $id, 'en');
        if ($english_id && !in_array($english_id, $translated, true)) {
            $translated[] = $english_id;
        }
    }
    return $translated;
}
add_filter('woocommerce_related_products', 'football_shop_translate_related_product_ids', 20, 3);

/** AJAX cart fragments do not receive the /en/ URL. Infer EN from translated products currently in the cart. */
function football_shop_is_english_storefront_request(): bool {
    static $checking_cart_language = false;
    if (football_shop_is_english()) {
        return true;
    }

    // WooCommerce registers and translates block metadata during init, before
    // its cart is available. Avoid querying the cart until WordPress is ready.
    if (!did_action('wp_loaded')) {
        return false;
    }
    if (
        $checking_cart_language ||
        !function_exists('WC') ||
        !WC()->cart ||
        !function_exists('pll_get_post_language')
    ) {
        return false;
    }
    $checking_cart_language = true;
    try {
        foreach (WC()->cart->get_cart() as $cart_item) {
            if ((string) pll_get_post_language((int) ($cart_item['product_id'] ?? 0)) === 'en') {
                return true;
            }
        }
        return false;
    } finally {
        $checking_cart_language = false;
    }
}
/** Translate WooCommerce strings that originate in plugin settings rather than Polylang page content. */
function football_shop_translate_checkout_string(string $translated, string $text, string $domain): string {
    if (!football_shop_is_english_storefront_request()) {
        return $translated;
    }
    $translations =
        $domain === 'football-shop'
            ? [
                'Panel klienta' => 'Customer dashboard',
                'Panel administracyjny' => 'Administration dashboard',
                'Mój profil' => 'My profile',
                'Wyloguj się' => 'Log out',
                'Twoje konto' => 'Your account',
                'Cześć, %s' => 'Hello, %s',
                'Tutaj sprawdzisz zamówienia oraz zaktualizujesz dane potrzebne do szybkich zakupów.' =>
                    'Review your orders and update the details needed for a faster checkout.',
                'Zamówienia' => 'Orders',
                'Historia zakupów' => 'Purchase history',
                'Do opłacenia' => 'Awaiting payment',
                'Zamówienia oczekujące' => 'Orders awaiting payment',
                'Dane i adresy' => 'Details and addresses',
                'Edytuj dane rozliczeniowe' => 'Edit billing details',
                'Ostatnie zamówienia' => 'Recent orders',
                'Zobacz wszystkie' => 'View all',
                'Nie masz jeszcze żadnych zamówień.' => 'You have not placed any orders yet.',
                'Administracja sklepu' => 'Store administration',
                'To konto zarządza sklepem. Zamówienia klientów i produkty obsługujesz w panelu administracyjnym.' =>
                    'This account manages the store. Customer orders and products are managed in the administration panel.',
                'Panel WordPress' => 'WordPress dashboard',
                'Ustawienia i zarządzanie stroną' => 'Website settings and management',
                'Zamówienia sklepu' => 'Store orders',
                'Obsługa wszystkich zamówień' => 'Manage all orders',
                'Produkty' => 'Products',
                'Dodawanie i edycja oferty' => 'Add and edit products',
                'Konto administratora' => 'Administrator account',
                'Widok klienta nie pokazuje tu historii zakupów, ponieważ zamówienia są zarządzane centralnie w panelu sklepu.' =>
                    'The customer view does not show purchase history here because orders are managed centrally in the store administration panel.',
                'Edytuj profil administratora' => 'Edit administrator profile',
            ]
            : [
                'Twój wybór' => 'Your selection',
                'Koszyk' => 'Cart',
                'Zobacz koszyk' => 'View cart',
                'Zamówienie' => 'Checkout',
                'Przejdź do płatności' => 'Proceed to checkout',
                'View cart' => 'View cart',
                'Checkout' => 'Checkout',
                'Subtotal:' => 'Subtotal:',
                'Remove this item' => 'Remove this item',
                'Produkt' => 'Product',
                'Product' => 'Product',
                'Kwota' => 'Subtotal',
                'Subtotal' => 'Subtotal',
                'Przesyłka' => 'Shipping',
                'Shipping' => 'Shipping',
                'Łącznie' => 'Total',
                'Total' => 'Total',
                'Przelew bankowy' => 'Bank transfer',
                'Dokonaj płatności przelewem bankowym.' => 'Make your payment by bank transfer.',
                'Płatność za pobraniem' => 'Cash on delivery',
                'Twoje dane osobowe będą wykorzystywane do realizacji zamówienia oraz w innych celach opisanych w naszej polityka prywatności.' =>
                    'Demonstration form values are not stored after the order is placed. Read the privacy policy for account data.',
                'Przeczytałem/am i akceptuję warunki i zasady' =>
                    'I have read and agree to the terms and conditions',
                'Złóż zamówienie' => 'Place demonstration order',
                'Dziękujemy. Otrzymaliśmy Twoje zamówienie.' =>
                    'Thank you. We have received your demonstration order.',
                'Szczegóły zamówienia' => 'Order details',
                'Adres rozliczeniowy' => 'Billing address',
                'Adres do wysyłki' => 'Shipping address',
                'Brak danych' => 'No data',
            ];
    return $translations[$text] ?? $translated;
}
add_filter('gettext', 'football_shop_translate_checkout_string', 30, 3);
/** Present add-to-cart feedback as a compact, branded success card. */
function football_shop_add_to_cart_notice(
    string $message,
    array $products = [],
    bool $show_qty = false,
): string {
    $is_english = function_exists('football_shop_is_english_storefront_request')
        ? football_shop_is_english_storefront_request()
        : football_shop_is_english();
    $cart_url = function_exists('football_shop_english_store_url')
        ? football_shop_english_store_url('cart')
        : '';
    if (!$cart_url) {
        $cart_url = wc_get_cart_url();
    }

    $product_id = $products ? (int) array_key_first($products) : 0;
    $product = $product_id ? wc_get_product($product_id) : false;
    $product_name = $product ? $product->get_name() : ($is_english ? 'Product' : 'Produkt');
    $label = $is_english ? 'View cart' : 'Zobacz koszyk';
    $text = $is_english ? 'has been added to your cart.' : 'został dodany do koszyka.';

    return sprintf(
        '<span class="football-shop-cart-notice"><span class="football-shop-cart-notice__icon" aria-hidden="true">✓</span><span class="football-shop-cart-notice__copy"><strong>%s</strong><span>%s</span></span><a href="%s" class="button wc-forward football-shop-cart-notice__action">%s <span aria-hidden="true">→</span></a></span>',
        esc_html($product_name),
        esc_html($text),
        esc_url($cart_url),
        esc_html($label),
    );
}
add_filter('wc_add_to_cart_message_html', 'football_shop_add_to_cart_notice', 30, 3);
/** Translate titles stored in an order before the user switched to English. */
function football_shop_translate_order_demo_value(string $value): string {
    if (!football_shop_is_english()) {
        return $value;
    }
    $translations = [
        'Przelew bankowy' => 'Bank transfer',
        'Płatność za pobraniem' => 'Cash on delivery',
        'Kurier InPost (demo)' => 'InPost courier (demo)',
        'Poczta Polska (demo)' => 'Polish Post (demo)',
        'Darmowa dostawa' => 'Free delivery',
    ];
    if (isset($translations[$value])) {
        return $translations[$value];
    }
    return football_shop_translate_condition_description($value);
}

function football_shop_translate_order_payment_method_title(string $title, WC_Order $order): string {
    return football_shop_translate_order_demo_value($title);
}
add_filter(
    'woocommerce_order_get_payment_method_title',
    'football_shop_translate_order_payment_method_title',
    20,
    2,
);

function football_shop_translate_order_shipping_item_name(string $name, WC_Order_Item $item): string {
    return $item instanceof WC_Order_Item_Shipping ? football_shop_translate_order_demo_value($name) : $name;
}
add_filter('woocommerce_order_item_get_name', 'football_shop_translate_order_shipping_item_name', 20, 2);
/** Exact translations for every detailed condition value present in the product import. */
function football_shop_translate_condition_description(string $value): string {
    if (!football_shop_is_english()) {
        return $value;
    }
    $translations = [
        'Bardzo dobry – drobna plamka na końcu rękawa.' =>
            'Very good – a small stain at the end of the sleeve.',
        'Dobry – gumowe T-Bary na ramionach są nieco lepkie i uszkodzone, wynikają z tego drobne zabrudzenia materiału.' =>
            'Good – the rubber T-bars on the shoulders are slightly sticky and damaged, causing minor marks on the fabric.',
        'Dobry – nieznacznie pozrywane szwy w dolnym przeszyciu koszulki na froncie, starta nalepka z rozmiarem na karku oraz jedno mikro zaciągnięcie na plecach.' =>
            'Good – slightly broken stitching along the lower front seam, a worn size label at the neck and one tiny pull on the back.',
        'Dobry – nieznacznie uszkodzony nadruk sponsora na froncie, plama na lewym barku, kolor biały nieco poszarzał.' =>
            'Good – a slightly damaged sponsor print on the front, a stain on the left shoulder and white colour that has slightly greyed.',
        'Slaby – bardzo mocno uszkodzone nadruki.' => 'Poor – heavily damaged prints.',
        'Zadowalający – odklejające się logotypy Reeboka na rekawkach oraz dwa zauważalne zaciągnięcia na plecach.' =>
            'Fair – peeling Reebok logos on the sleeves and two noticeable pulls on the back.',
        'Zadowalający – urwany szew pod kołnierzem na froncie oraz uszkodzony nadruk na plecach i związane z nim zabrudzenia materiału.' =>
            'Fair – a broken seam below the front collar, a damaged back print and associated marks on the fabric.',
        'Zadowalający – zauważalna liczba zaciągnięć, szczególnie na plecach oraz nieco zabrudzone paski producenta na rękawkach.' =>
            'Fair – a noticeable number of pulls, especially on the back, and slightly marked manufacturer stripes on the sleeves.',
        'Bardzo dobry – drobne pęknięcia na nadruku sponsora.' =>
            'Very good – minor cracks in the sponsor print.',
        'Bardzo dobry – dwa drobne zabrudzenia na czerwonej stronie kurtki.' =>
            'Very good – two small marks on the red side of the jacket.',
        'Bardzo dobry – dwa mikro zaciągnięcia na plecach i nieznacznie przybrudzony nadruk sponsora na froncie.' =>
            'Very good – two tiny pulls on the back and a slightly marked sponsor print on the front.',
        'Bardzo dobry – dwa mikro zaciągnięcia oraz nieznacznie popękana nalepka na rękawku.' =>
            'Very good – two tiny pulls and a slightly cracked sleeve badge.',
        'Bardzo dobry – dwa nieduże zaciągnięcia na plecach przy nadruku zawodnika.' =>
            'Very good – two small pulls on the back near the player print.',
        'Bardzo dobry – dwa niewielkie zaciągnięcia oraz mikro plamka.' =>
            'Very good – two small pulls and a tiny stain.',
        'Bardzo dobry – dwie mikro plamki na froncie.' => 'Very good – two tiny stains on the front.',
        'Bardzo dobry – jedno drobne zabrudzenie materiału na froncie oraz brak nalepki producenta w dolnej części koszulki.' =>
            'Very good – one small mark on the front fabric and a missing manufacturer label at the bottom of the shirt.',
        'Bardzo dobry – jedno drobne zaciągnięcie u dołu koszulki.' =>
            'Very good – one small pull at the bottom of the shirt.',
        'Bardzo dobry – kilka drobnych zabrudzeń materiału.' =>
            'Very good – a few small marks on the fabric.',
        'Bardzo dobry – kilka mikro zaciągnięć oraz jedna drobna plamka na rękawku.' =>
            'Very good – a few tiny pulls and one small stain on the sleeve.',
        'Bardzo dobry – kilka mikro zaciągnięć oraz ucięta metka ze środka koszulki.' =>
            'Very good – a few tiny pulls and the inner label has been cut out.',
        'Bardzo dobry – kilka mikro zaciągnięć.' => 'Very good – a few tiny pulls.',
        'Bardzo dobry – mikro plamka oraz trzy malutkie zaciągnięcia na rękawie.' =>
            'Very good – a tiny stain and three very small pulls on the sleeve.',
        'Bardzo dobry – mikro zaciągnięcie na plecach.' => 'Very good – a tiny pull on the back.',
        'Bardzo dobry – mikro zaciągnięcie na rękawku.' => 'Very good – a tiny pull on the sleeve.',
        'Bardzo dobry – niewielka plamka na lewo od nadruku sponsora na froncie oraz nieznacznie popękany patch na prawym rękawie.' =>
            'Very good – a small stain to the left of the sponsor print on the front and a slightly cracked patch on the right sleeve.',
        'Bardzo dobry – nieznacznie pomarszczony nadruk na plecach oraz dwa mikro zaciągnięcia.' =>
            'Very good – a slightly creased back print and two tiny pulls.',
        'Bardzo dobry – nieznacznie pomarszczony nadruk sponsora oraz drobne zabrudzenie z tyłu koszulki.' =>
            'Very good – a slightly creased sponsor print and a small mark on the back of the shirt.',
        'Bardzo dobry – nieznacznie popękany nadruk na plecach.' =>
            'Very good – a slightly cracked back print.',
        'Bardzo dobry – nieznacznie popękany nadruk sponsora na froncie.' =>
            'Very good – a slightly cracked sponsor print on the front.',
        'Bardzo dobry – nieznacznie popękany nadruk sponsora na rękawku.' =>
            'Very good – a slightly cracked sponsor print on the sleeve.',
        'Bardzo dobry – nieznacznie uszkodzona cyfra 0 w nadruku na plecach.' =>
            'Very good – the number 0 in the back print is slightly damaged.',
        'Bardzo dobry – nieznacznie uszkodzone gumowe T-Bary na ramionach.' =>
            'Very good – slightly damaged rubber T-bars on the shoulders.',
        'Bardzo dobry – nieznacznie uszkodzony jeden z gumowych pasków na łączeniu rękawa z ramieniem.' =>
            'Very good – one rubber stripe at the sleeve-to-shoulder join is slightly damaged.',
        'Bardzo dobry – nieznacznie uszkodzony nadruk sponsora.' =>
            'Very good – a slightly damaged sponsor print.',
        'Bardzo dobry – starta nalepka z rozmiarem na karku.' =>
            'Very good – the size label at the neck is worn.',
        'Bardzo dobry – subtelna plama na materiale na froncie koszulki, pod kołnierzem.' =>
            'Very good – a faint fabric stain on the front below the collar.',
        'Bardzo dobry – trzy mikro zaciągnięcia.' => 'Very good – three tiny pulls.',
        'Bardzo dobry – trzy subtelne plamy na rękawie.' => 'Very good – three faint stains on the sleeve.',
        'Bardzo dobry – zaciągnięcie materiału na rękawku, nad patchem ligowym.' =>
            'Very good – a pull in the sleeve fabric above the league patch.',
        'Bardzo dobry – zauważalne drobne zaciągnięcia.' => 'Very good – noticeable small pulls.',
        'BNWT – Koszulka nowa, z metkami, posiada jednak kilka drobnych zabrudzeń materiału.' =>
            'BNWT – new with tags, with a few small marks on the fabric.',
        'BNWT – Koszulka nowa, z metkami.' => 'BNWT – new with tags.',
        'BNWT – Koszulka nowa, z metkami. Posiada jednak drobne zabrudzenie na karku.' =>
            'BNWT – new with tags, with a small mark at the neck.',
        'BNWT – Koszulka nowa, z metkami. Posiada jednak nieznaczne pęknięcia na nadruku z tyłu koszulki.' =>
            'BNWT – new with tags, with slight cracks in the print on the back.',
        'Dobry – gdzieniegdzie występujące mikro zaciągnięcia.' => 'Good – tiny pulls in places.',
        'Dobry – kilka drobnych zabrudzeń materiału oraz jedno mikro zaciągnięcie.' =>
            'Good – a few small fabric marks and one tiny pull.',
        'Dobry – kilka niewielkich i drobnych zabrudzeń materiału.' =>
            'Good – several small marks on the fabric.',
        'Dobry – kilka zabrudzeń materiału na rękawach.' => 'Good – several fabric marks on the sleeves.',
        'Dobry – nieznaczna liczba mikro zaciągnięć materiału.' =>
            'Good – a small number of tiny fabric pulls.',
        'Dobry – nieznaczna liczba niedużych zaciągnięć oraz mikro plamka na rękawku.' =>
            'Good – a small number of pulls and a tiny stain on the sleeve.',
        'Dobry – nieznaczna liczba zaciągnięć oraz jedno mikro plamka.' =>
            'Good – a small number of pulls and one tiny stain.',
        'Dobry – nieznacznie uszkodzony nadruk na plecach.' => 'Good – a slightly damaged back print.',
        'Dobry – nieznacznie uszkodzony nadruk sponsora na froncie.' =>
            'Good – a slightly damaged sponsor print on the front.',
        'Dobry – popękany nadruk sponsora na froncie.' => 'Good – a cracked sponsor print on the front.',
        'Słaby – znaczna liczba mikro i niewielkich zaciągnięć na całej powierzchni koszulki, głównie w jej dolnej części i na rękawach.' =>
            'Poor – a substantial number of tiny and small pulls across the shirt, mainly at the bottom and on the sleeves.',
        'Słaby – znaczna liczba mniejszych i większych zaciągnięć, nieco wyblakły i sprany nadruk sponsora.' =>
            'Poor – many small and larger pulls, with a somewhat faded and washed sponsor print.',
        'Zadowalający – plamy na ramionach oraz mikro zaciągnięcie na froncie.' =>
            'Fair – stains on the shoulders and a tiny pull on the front.',
        'Zadowalający – znacznie popękany nadruk sponsora oraz kilka zabrudzeń materiału.' =>
            'Fair – a heavily cracked sponsor print and several fabric marks.',
    ];
    return $translations[$value] ?? $value;
}
