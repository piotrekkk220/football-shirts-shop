<?php
defined('ABSPATH') || exit();

function football_shop_demo_text(string $pl, string $en): string {
    return football_shop_is_english() ? $en : $pl;
}

function football_shop_add_demo_body_class(array $classes): array {
    $classes[] = 'football-shop-demo';
    return $classes;
}
add_filter('body_class', 'football_shop_add_demo_body_class');
/** Simulated customer access: it validates display-only credentials and never creates a WordPress user or session. */
function football_shop_demo_account_credentials(): array {
    return ['login' => 'klient_testowy', 'password' => 'FootballDemo!2026'];
}

function football_shop_demo_account_base_url(): string {
    return football_shop_english_store_url('myaccount') ?: wc_get_page_permalink('myaccount');
}

function football_shop_is_demo_account_preview(): bool {
    return is_account_page() &&
        !is_user_logged_in() &&
        (string) ($_GET['football_shop_demo_account'] ?? '') === '1';
}

function football_shop_handle_demo_account_login(): void {
    if (
        is_admin() ||
        !is_account_page() ||
        ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' ||
        (string) ($_POST['football_shop_demo_account_action'] ?? '') !== 'login'
    ) {
        return;
    }

    $account_url = football_shop_demo_account_base_url();
    $nonce = isset($_POST['football_shop_demo_account_nonce'])
        ? (string) wp_unslash($_POST['football_shop_demo_account_nonce'])
        : '';
    $login = isset($_POST['football_shop_demo_login'])
        ? sanitize_user(wp_unslash($_POST['football_shop_demo_login']))
        : '';
    $password = isset($_POST['football_shop_demo_password'])
        ? (string) wp_unslash($_POST['football_shop_demo_password'])
        : '';
    $credentials = football_shop_demo_account_credentials();

    if (
        !wp_verify_nonce($nonce, 'football_shop_demo_account_login') ||
        !hash_equals($credentials['login'], $login) ||
        !hash_equals($credentials['password'], $password)
    ) {
        wp_safe_redirect(add_query_arg('football_shop_demo_error', '1', $account_url));
        exit();
    }

    wp_safe_redirect(add_query_arg('football_shop_demo_account', '1', $account_url));
    exit();
}
add_action('template_redirect', 'football_shop_handle_demo_account_login', 0);

function football_shop_render_demo_account_login(callable $copy): string {
    $credentials = football_shop_demo_account_credentials();
    $account_url = football_shop_demo_account_base_url();
    $is_invalid = (string) ($_GET['football_shop_demo_error'] ?? '') === '1';
    $error = $is_invalid
        ? '<p class="football-shop-demo-login__error" role="alert">' .
            esc_html(
                $copy(
                    'Nieprawidłowy login lub hasło. Skorzystaj z danych demonstracyjnych.',
                    'Incorrect login or password. Use the demonstration credentials.',
                ),
            ) .
            '</p>'
        : '';

    return football_shop_commerce_page_header(
        'FootballShirts',
        $copy('Moje konto', 'My account'),
        $copy(
            'Zaloguj się, aby zobaczyć dane konta demonstracyjnego.',
            'Sign in to view the demonstration account details.',
        ),
    ) .
        '<section class="football-shop-demo-login" aria-labelledby="football-shop-demo-login-title">' .
        '<div class="football-shop-demo-login__intro">' .
        '<span class="football-shop-demo-login__icon" aria-hidden="true">&#10003;</span>' .
        '<div class="football-shop-demo-login__intro-copy"><p class="football-shop-demo-login__eyebrow">' .
        esc_html($copy('DEMO FOOTBALLSHIRTS', 'FOOTBALLSHIRTS DEMO')) .
        '</p><h2 id="football-shop-demo-login-title">' .
        esc_html($copy('Konto testowe', 'Test account')) .
        '</h2><p>' .
        esc_html(
            $copy(
                'Zobacz panel klienta na wspólnym koncie demonstracyjnym w trybie tylko do odczytu.',
                'View the customer panel on a shared, read-only demonstration account.',
            ),
        ) .
        '</p><small>' .
        esc_html(
            $copy(
                'To publiczne dane testowe — nie wpisuj danych osobowych.',
                'These are public test credentials — do not enter personal data.',
            ),
        ) .
        '</small></div>' .
        '<dl class="football-shop-demo-login__credentials"><div><dt>' .
        esc_html($copy('Login', 'Login')) .
        '</dt><dd><code>' .
        esc_html($credentials['login']) .
        '</code></dd></div><div><dt>' .
        esc_html($copy('Hasło', 'Password')) .
        '</dt><dd><code>' .
        esc_html($credentials['password']) .
        '</code></dd></div></dl>' .
        '</div>' .
        $error .
        '<form method="post" action="' .
        esc_url($account_url) .
        '"><input type="hidden" name="football_shop_demo_account_action" value="login"><input type="hidden" name="football_shop_demo_account_nonce" value="' .
        esc_attr(wp_create_nonce('football_shop_demo_account_login')) .
        '"><h2 class="football-shop-demo-login__form-title">' .
        esc_html($copy('Logowanie', 'Sign in')) .
        '</h2><p><label for="football-shop-demo-login">' .
        esc_html($copy('Nazwa użytkownika lub adres e-mail', 'Username or email address')) .
        ' <span aria-hidden="true">*</span></label><input id="football-shop-demo-login" name="football_shop_demo_login" type="text" autocomplete="username" required></p><p><label for="football-shop-demo-password">' .
        esc_html($copy('Hasło', 'Password')) .
        ' <span aria-hidden="true">*</span></label><input id="football-shop-demo-password" name="football_shop_demo_password" type="password" autocomplete="current-password" required></p><div class="football-shop-demo-login__actions"><label class="football-shop-demo-login__remember"><input name="football_shop_demo_remember" type="checkbox" value="1"><span>' .
        esc_html($copy('Zapamiętaj mnie', 'Remember me')) .
        '</span></label><button class="button football-shop-demo-login__submit" type="submit">' .
        esc_html($copy('Zaloguj się', 'Sign in')) .
        '</button></div></form></section>';
}
function football_shop_render_demo_account_preview(string $content): string {
    if (is_admin() || !is_account_page() || is_user_logged_in()) {
        return $content;
    }

    $is_english = football_shop_is_english();
    $copy = static fn(string $pl, string $en): string => $is_english ? $en : $pl;
    if (!football_shop_is_demo_account_preview()) {
        return football_shop_render_demo_account_login($copy);
    }

    $account_url = football_shop_demo_account_base_url();
    $tabs = [
        'dashboard' => [
            'label' => $copy('Panel', 'Dashboard'),
            'title' => $copy('Panel', 'Dashboard'),
            'text' => $copy(
                'Cześć, klient_testowy! To statyczny podgląd konta demonstracyjnego. Nie zbiera ani nie zapisuje żadnych danych.',
                'Hello, klient_testowy! This is a static demonstration account preview. It does not collect or store any information.',
            ),
        ],
        'orders' => [
            'label' => $copy('Zamówienia', 'Orders'),
            'title' => $copy('Zamówienia', 'Orders'),
            'text' => $copy(
                'Ten widok demonstracyjny nie przechowuje historii zamówień.',
                'This demonstration view does not retain an order history.',
            ),
        ],
        'downloads' => [
            'label' => $copy('Pliki do pobrania', 'Downloads'),
            'title' => $copy('Pliki do pobrania', 'Downloads'),
            'text' => $copy('Nie masz żadnych plików do pobrania.', 'You have no downloads available.'),
        ],
        'addresses' => [
            'label' => $copy('Adresy', 'Addresses'),
            'title' => $copy('Adresy', 'Addresses'),
            'text' => $copy(
                'Adresy nie są dostępne w tym publicznym demo i nie są nigdzie przechowywane.',
                'Addresses are not available in this public demo and are not stored anywhere.',
            ),
        ],
        'details' => [
            'label' => $copy('Szczegóły konta', 'Account details'),
            'title' => $copy('Szczegóły konta', 'Account details'),
            'text' => $copy(
                'Edycja danych konta jest wyłączona w wersji demonstracyjnej.',
                'Account editing is disabled in the demonstration version.',
            ),
        ],
    ];
    $navigation = '';
    $panels = '';

    foreach ($tabs as $tab_id => $tab) {
        $is_active = 'dashboard' === $tab_id;
        $tab_dom_id = 'football-shop-demo-account-tab-' . $tab_id;
        $panel_dom_id = 'football-shop-demo-account-panel-' . $tab_id;
        $navigation .=
            '<li' .
            ($is_active ? ' class="is-active"' : '') .
            '><button id="' .
            esc_attr($tab_dom_id) .
            '" type="button" role="tab" aria-controls="' .
            esc_attr($panel_dom_id) .
            '" aria-selected="' .
            ($is_active ? 'true' : 'false') .
            '" tabindex="' .
            ($is_active ? '0' : '-1') .
            '" data-demo-account-tab="' .
            esc_attr($tab_id) .
            '">' .
            esc_html($tab['label']) .
            '</button></li>';
        $panels .=
            '<section id="' .
            esc_attr($panel_dom_id) .
            '" class="football-shop-static-account__panel" role="tabpanel" aria-labelledby="' .
            esc_attr($tab_dom_id) .
            '" data-demo-account-panel="' .
            esc_attr($tab_id) .
            '"' .
            ($is_active ? '' : ' hidden') .
            '><h2>' .
            esc_html($tab['title']) .
            '</h2><p>' .
            esc_html($tab['text']) .
            '</p></section>';
    }

    return football_shop_commerce_page_header(
        'FootballShirts',
        $copy('Moje konto', 'My account'),
        $copy('Statyczny podgląd konta demonstracyjnego.', 'Static demonstration account preview.'),
    ) .
        '<section class="football-shop-static-account" aria-label="' .
        esc_attr($copy('Panel konta demonstracyjnego', 'Demonstration account panel')) .
        '"><nav class="football-shop-static-account__navigation" aria-label="' .
        esc_attr($copy('Nawigacja konta', 'Account navigation')) .
        '"><ul role="tablist" aria-orientation="vertical">' .
        $navigation .
        '<li class="football-shop-static-account__logout"><a href="' .
        esc_url($account_url) .
        '">' .
        esc_html($copy('Wyloguj się', 'Log out')) .
        '</a></li></ul></nav><div class="football-shop-static-account__content">' .
        $panels .
        '<p class="football-shop-static-account__notice" role="status">' .
        esc_html(
            $copy(
                'Tryb demonstracyjny: żadna z tych zakładek nie zapisuje danych ani nie wykonuje operacji sklepowych.',
                'Demonstration mode: none of these tabs stores information or performs store operations.',
            ),
        ) .
        '</p></div></section>';
}
add_filter('the_content', 'football_shop_render_demo_account_preview', 30);
/** Public portfolio mode: visitors cannot create accounts or store profile/address data. */
function football_shop_disable_demo_account_registration($pre_option) {
    return is_admin() ? $pre_option : 'no';
}
add_filter(
    'pre_option_woocommerce_enable_myaccount_registration',
    'football_shop_disable_demo_account_registration',
);

function football_shop_disable_wordpress_registration($pre_option) {
    return is_admin() ? $pre_option : 0;
}
add_filter('pre_option_users_can_register', 'football_shop_disable_wordpress_registration');

function football_shop_block_demo_registration(
    WP_Error $errors,
    string $username = '',
    string $email = '',
): WP_Error {
    $errors->add(
        'football_shop_demo_registration_disabled',
        football_shop_demo_text(
            'Rejestracja jest wyłączona — to publiczne demo. Otwórz podgląd panelu klienta.',
            'Registration is disabled — this is a public demo. Open the customer-panel preview.',
        ),
    );
    return $errors;
}
add_filter('woocommerce_process_registration_errors', 'football_shop_block_demo_registration', 1, 3);

function football_shop_block_demo_account_address_save(
    int $user_id,
    string $address_type,
    array $address,
    WC_Customer $customer,
): void {
    if (!current_user_can('manage_woocommerce')) {
        wc_add_notice(
            football_shop_demo_text(
                'Dane adresowe nie są zapisywane w tym demo.',
                'Address details are not stored in this demo.',
            ),
            'error',
        );
    }
}
add_action(
    'woocommerce_after_save_address_validation',
    'football_shop_block_demo_account_address_save',
    1,
    4,
);

function football_shop_block_demo_account_profile_save(WP_Error $errors, WP_User $user): void {
    if (!user_can($user, 'manage_woocommerce')) {
        $errors->add(
            'football_shop_demo_profile_read_only',
            football_shop_demo_text(
                'Edycja danych konta jest wyłączona w tym demo.',
                'Account editing is disabled in this demo.',
            ),
        );
    }
}
add_action('woocommerce_save_account_details_errors', 'football_shop_block_demo_account_profile_save', 1, 2);

function football_shop_redirect_demo_account_data_endpoints(): void {
    if (!is_account_page() || current_user_can('manage_woocommerce')) {
        return;
    }
    $blocked = ['edit-address', 'edit-account', 'payment-methods', 'add-payment-method'];
    foreach ($blocked as $endpoint) {
        if (!is_wc_endpoint_url($endpoint)) {
            continue;
        }
        wc_add_notice(
            football_shop_demo_text(
                'Edycja danych jest wyłączona w tym demo.',
                'Data editing is disabled in this demo.',
            ),
            'notice',
        );
        $target = football_shop_english_store_url('myaccount') ?: wc_get_page_permalink('myaccount');
        wp_safe_redirect($target);
        exit();
    }
}
add_action('template_redirect', 'football_shop_redirect_demo_account_data_endpoints', 2);

function football_shop_demo_checkout_notice(): void {
    wc_print_notice(
        football_shop_demo_text(
            'Projekt demonstracyjny: pola adresowe są tylko do prezentacji formularza. Użyj fikcyjnych danych (np. „Jan Demo”) — po złożeniu zamówienia nie zostaną zapisane. Dostawa i płatność są symulowane.',
            'Portfolio demonstration: address fields are shown only to present the form. Use fictional data (for example “Jane Demo”) — they are not stored after the order is placed. Delivery and payment are simulated.',
        ),
        'notice',
    );
}
add_action('woocommerce_before_checkout_form', 'football_shop_demo_checkout_notice', 5);

function football_shop_demo_checkout_fields(array $fields): array {
    $placeholders = [
        'billing_first_name' => football_shop_demo_text('np. Jan Demo', 'e.g. Jane Demo'),
        'billing_last_name' => football_shop_demo_text('np. Kowalski', 'e.g. Smith'),
        'billing_company' => football_shop_demo_text('np. Firma Demo', 'e.g. Demo Company'),
        'billing_country' => football_shop_demo_text('Polska (demo)', 'United Kingdom (demo)'),
        'billing_address_1' => football_shop_demo_text('np. Ulica Demonstracyjna 1', 'e.g. 1 Demo Street'),
        'billing_address_2' => football_shop_demo_text('np. lokal 2', 'e.g. Suite 2'),
        'billing_postcode' => football_shop_demo_text('np. 00-000', 'e.g. AB1 2CD'),
        'billing_city' => football_shop_demo_text('np. Warszawa', 'e.g. London'),
        'billing_phone' => football_shop_demo_text('np. 000 000 000', 'e.g. 000 000 000'),
        'billing_email' => football_shop_demo_text('np. demo@example.test', 'e.g. demo@example.test'),
    ];

    foreach (['billing', 'shipping'] as $section) {
        foreach ($fields[$section] ?? [] as $key => $field) {
            $fields[$section][$key]['required'] = false;
            $fields[$section][$key]['placeholder'] =
                $placeholders[$key] ??
                football_shop_demo_text(
                    'Dane demonstracyjne — nie wpisuj prawdziwych danych',
                    'Demonstration data — do not enter real data',
                );
            $fields[$section][$key]['description'] = football_shop_demo_text(
                'Pole demonstracyjne — wartość nie zostanie zapisana.',
                'Demonstration field — the value will not be stored.',
            );
        }
    }
    $fields['order'] = [];
    return $fields;
}
add_filter('woocommerce_checkout_fields', 'football_shop_demo_checkout_fields', 100);

/** Keep the address form visible but discard all personal checkout data before WooCommerce creates an order or updates a customer. */
function football_shop_discard_demo_checkout_personal_data(array $data): array {
    foreach (array_keys($data) as $key) {
        if (str_starts_with($key, 'billing_') || str_starts_with($key, 'shipping_')) {
            unset($data[$key]);
        }
    }
    return $data;
}
add_filter('woocommerce_checkout_posted_data', 'football_shop_discard_demo_checkout_personal_data', 999);
/** Guest checkout data must not remain in a WooCommerce session in this portfolio demo. */
function football_shop_clear_demo_guest_customer_data($customer): void {
    if (is_user_logged_in() || !($customer instanceof WC_Customer)) {
        return;
    }

    $fields = [
        'billing_first_name',
        'billing_last_name',
        'billing_company',
        'billing_address_1',
        'billing_address_2',
        'billing_city',
        'billing_state',
        'billing_postcode',
        'billing_phone',
        'billing_email',
        'shipping_first_name',
        'shipping_last_name',
        'shipping_company',
        'shipping_address_1',
        'shipping_address_2',
        'shipping_city',
        'shipping_state',
        'shipping_postcode',
    ];
    foreach ($fields as $field) {
        $method = 'set_' . $field;
        if (is_callable([$customer, $method])) {
            $customer->$method('');
        }
    }
    if (is_callable([$customer, 'set_session'])) {
        $customer->set_session();
    }
}

add_action('woocommerce_checkout_update_customer', 'football_shop_clear_demo_guest_customer_data', 999, 1);
add_action(
    'woocommerce_cart_loaded_from_session',
    static function (): void {
        if (function_exists('WC') && WC()->customer) {
            football_shop_clear_demo_guest_customer_data(WC()->customer);
        }
    },
    100,
);

function football_shop_demo_checkout_button_text(string $text): string {
    return football_shop_demo_text('Pokaż potwierdzenie demonstracji', 'Show demonstration confirmation');
}
add_filter('woocommerce_order_button_text', 'football_shop_demo_checkout_button_text');

function football_shop_demo_cart_button_text(string $text): string {
    return football_shop_demo_text(
        'Przejdź do demonstracyjnego checkoutu',
        'Proceed to demonstration checkout',
    );
}
add_filter('woocommerce_proceed_to_checkout_text', 'football_shop_demo_cart_button_text');

function football_shop_demo_shipping_labels(array $rates): array {
    foreach ($rates as $rate) {
        $rate->label .= football_shop_is_english() ? ' (demo)' : ' (demo)';
    }
    return $rates;
}
add_filter('woocommerce_package_rates', 'football_shop_demo_shipping_labels', 20);
/** Keep the public delivery promise visible in the demo cart and checkout. */
function football_shop_demo_cart_qualifies_for_free_shipping(): bool {
    return function_exists('WC') && WC()->cart && (float) WC()->cart->get_cart_contents_total() >= 300;
}

function football_shop_render_demo_free_shipping_row(): void {
    if (!football_shop_demo_cart_qualifies_for_free_shipping()) {
        return;
    }

    $heading = football_shop_demo_text('Dostawa', 'Delivery');
    $label = football_shop_demo_text('Darmowa dostawa od 300 zł (demo)', 'Free delivery from 300 zł (demo)');
    echo '<tr class="football-shop-demo-free-shipping"><th>' .
        esc_html($heading) .
        '</th><td data-title="' .
        esc_attr($heading) .
        '"><strong>' .
        esc_html($label) .
        '</strong></td></tr>';
}
add_action('woocommerce_cart_totals_before_order_total', 'football_shop_render_demo_free_shipping_row');
add_action('woocommerce_review_order_before_order_total', 'football_shop_render_demo_free_shipping_row');

/** Local confirmation for JavaScript-enabled visitors. It does not create any WooCommerce object. */
function football_shop_render_demo_checkout_confirmation(): void {
    if (!is_checkout() || is_order_received_page()) {
        return;
    }
    $store_url = football_shop_english_store_url('shop') ?: home_url('/');
    echo '<section id="football-shop-demo-checkout-result" class="football-shop-demo-checkout-result" tabindex="-1" aria-live="polite" hidden>';
    echo '<p class="football-shop-demo-checkout-result__eyebrow">' .
        esc_html(football_shop_demo_text('TRYB DEMONSTRACYJNY', 'DEMONSTRATION MODE')) .
        '</p>';
    echo '<h2>' .
        esc_html(football_shop_demo_text('Potwierdzenie wyświetlone', 'Confirmation displayed')) .
        '</h2>';
    echo '<p>' .
        esc_html(
            football_shop_demo_text(
                'To jest wyłącznie symulacja interfejsu. Nie utworzono zamówienia, nie pobrano płatności, nie zmieniono stanu magazynowego ani nie zapisano danych formularza.',
                'This is an interface simulation only. No order was created, no payment was taken, stock was not changed and form data was not saved.',
            ),
        ) .
        '</p>';
    echo '<a class="button" href="' .
        esc_url($store_url) .
        '">' .
        esc_html(football_shop_demo_text('Wróć do sklepu', 'Return to store')) .
        '</a>';
    echo '</section>';
}
add_action('woocommerce_after_checkout_form', 'football_shop_render_demo_checkout_confirmation', 20);

function football_shop_registration_client_key(): string {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    return hash_hmac('sha256', $ip, wp_salt('nonce'));
}

function football_shop_registration_attempt_allowed(): bool {
    return false === get_transient('football_shop_register_lock_' . football_shop_registration_client_key());
}

function football_shop_note_registration_attempt(bool $failed): void {
    $key = 'football_shop_register_attempts_' . football_shop_registration_client_key();
    $attempts = (int) get_transient($key);
    if ($failed) {
        $attempts++;
        set_transient($key, $attempts, HOUR_IN_SECONDS);
        if ($attempts >= 5) {
            set_transient(
                'football_shop_register_lock_' . football_shop_registration_client_key(),
                1,
                HOUR_IN_SECONDS,
            );
        }
        error_log('FootballShirts registration protection: rejected attempt from anonymised client.');
        return;
    }
    delete_transient($key);
}

function football_shop_registration_protection_fields(): void {
    $answer = wp_rand(3, 9) . '+' . wp_rand(1, 8);
    $sum = array_sum(array_map('intval', explode('+', $answer)));
    $token = wp_create_nonce('football_shop_register_' . $sum);
    echo '<p class="form-row form-row-wide football-shop-honeypot" aria-hidden="true"><label for="football_shop_website">Website</label><input type="text" id="football_shop_website" name="football_shop_website" tabindex="-1" autocomplete="off"></p>';
    echo '<p class="form-row form-row-wide"><label for="football_shop_human_check">' .
        esc_html(football_shop_demo_text('Kontrola antyspamowa: ile to ', 'Spam check: what is ')) .
        esc_html($answer) .
        '? <span class="required">*</span></label><input type="number" id="football_shop_human_check" name="football_shop_human_check" required inputmode="numeric"></p>';
    echo '<input type="hidden" name="football_shop_human_token" value="' . esc_attr($token) . '">';
}
add_action('woocommerce_register_form', 'football_shop_registration_protection_fields');

function football_shop_validate_registration_protection(
    WP_Error $errors,
    string $username,
    string $email,
): WP_Error {
    $honeypot = isset($_POST['football_shop_website'])
        ? trim((string) wp_unslash($_POST['football_shop_website']))
        : '';
    $answer = isset($_POST['football_shop_human_check'])
        ? (string) wp_unslash($_POST['football_shop_human_check'])
        : '';
    $valid_token = false;
    for ($sum = 4; $sum <= 17; $sum++) {
        if (
            isset($_POST['football_shop_human_token']) &&
            wp_verify_nonce(
                (string) wp_unslash($_POST['football_shop_human_token']),
                'football_shop_register_' . $sum,
            ) &&
            (int) $answer === $sum
        ) {
            $valid_token = true;
            break;
        }
    }
    if (!football_shop_registration_attempt_allowed()) {
        $errors->add(
            'football_shop_rate_limited',
            football_shop_demo_text(
                'Zbyt wiele prób rejestracji. Spróbuj ponownie za godzinę.',
                'Too many registration attempts. Please try again in one hour.',
            ),
        );
        football_shop_note_registration_attempt(true);
        return $errors;
    }
    if ($honeypot !== '' || !$valid_token) {
        $errors->add(
            'football_shop_spam_check',
            football_shop_demo_text(
                'Nie udało się przejść kontroli antyspamowej.',
                'The anti-spam check was not completed.',
            ),
        );
        football_shop_note_registration_attempt(true);
        return $errors;
    }
    football_shop_note_registration_attempt(false);
    return $errors;
}
add_filter(
    'woocommerce_process_registration_errors',
    'football_shop_validate_registration_protection',
    20,
    3,
);

function football_shop_created_customer_requires_verification(int $customer_id): void {
    $token = wp_generate_password(48, false, false);
    update_user_meta($customer_id, 'football_shop_email_verified', '0');
    update_user_meta($customer_id, 'football_shop_email_verification_token', wp_hash($token));
    $user = get_user_by('id', $customer_id);
    if (!$user) {
        return;
    }
    $url = add_query_arg(['football_shop_verify_email' => $customer_id, 'token' => $token], home_url('/'));
    $subject = football_shop_demo_text(
        'Potwierdź adres e-mail — FootballShirts',
        'Confirm your email address — FootballShirts',
    );
    $message =
        football_shop_demo_text(
            'Potwierdź adres e-mail, aby aktywować konto demonstracyjne:',
            'Confirm your email address to activate your demonstration account:',
        ) .
        "\n\n" .
        $url;
    wp_mail($user->user_email, $subject, $message);
}
add_action('woocommerce_created_customer', 'football_shop_created_customer_requires_verification');

function football_shop_block_unverified_login($user, string $username, string $password) {
    if (!($user instanceof WP_User) || user_can($user, 'manage_woocommerce')) {
        return $user;
    }
    if ('0' === (string) get_user_meta($user->ID, 'football_shop_email_verified', true)) {
        error_log('FootballShirts login protection: blocked unverified account.');
        return new WP_Error(
            'football_shop_unverified_email',
            football_shop_demo_text(
                'Najpierw potwierdź adres e-mail przez link wysłany po rejestracji.',
                'Please confirm your email address using the link sent after registration.',
            ),
        );
    }
    return $user;
}
add_filter('authenticate', 'football_shop_block_unverified_login', 100, 3);
/** Do not reveal whether a username or email exists when a storefront login fails. */
function football_shop_friendly_login_error(
    WP_Error $errors,
    string $username = '',
    string $password = '',
): WP_Error {
    $error_codes = ['invalid_username', 'incorrect_password', 'authentication_failed'];
    foreach ($error_codes as $code) {
        if ($errors->get_error_message($code) === '') {
            continue;
        }
        $errors->remove($code);
        $errors->add(
            'football_shop_invalid_login',
            football_shop_demo_text(
                'Nieprawidłowy login lub hasło. Sprawdź dane i spróbuj ponownie.',
                'Incorrect username or password. Check your details and try again.',
            ),
        );
    }
    return $errors;
}
add_filter('woocommerce_process_login_errors', 'football_shop_friendly_login_error', 20, 3);

function football_shop_verify_registration_email(): void {
    if (!isset($_GET['football_shop_verify_email'], $_GET['token']) || is_admin()) {
        return;
    }
    $user_id = absint($_GET['football_shop_verify_email']);
    $token = sanitize_text_field(wp_unslash($_GET['token']));
    $stored = (string) get_user_meta($user_id, 'football_shop_email_verification_token', true);
    if ($user_id && $stored && hash_equals($stored, wp_hash($token))) {
        update_user_meta($user_id, 'football_shop_email_verified', '1');
        delete_user_meta($user_id, 'football_shop_email_verification_token');
        wc_add_notice(
            football_shop_demo_text(
                'Adres e-mail został potwierdzony. Możesz się zalogować.',
                'Email address confirmed. You can now sign in.',
            ),
            'success',
        );
        wp_safe_redirect(wc_get_page_permalink('myaccount'));
        exit();
    }
    wp_die(
        esc_html(
            football_shop_demo_text(
                'Nieprawidłowy lub wygasły link potwierdzający.',
                'Invalid or expired confirmation link.',
            ),
        ),
        '',
        ['response' => 400],
    );
}
add_action('template_redirect', 'football_shop_verify_registration_email', 1);

function football_shop_note_failed_login(string $username): void {
    error_log('FootballShirts login monitoring: failed login attempt for an anonymised identifier.');
}
add_action('wp_login_failed', 'football_shop_note_failed_login');
