<?php
defined('ABSPATH') || exit();

function football_shop_demo_privacy_contact_email(): string {
    $email = (string) get_option('football_shop_company_email', '');
    return is_email($email) ? $email : (string) get_option('admin_email', '');
}

/** Replaces legacy shop-policy copy with the policy that applies to this demo. */
function football_shop_render_demo_privacy_policy(string $content): string {
    if (is_admin() || !is_page()) {
        return $content;
    }

    $slug = (string) get_post_field('post_name', get_queried_object_id());
    if (!in_array($slug, ['polityka-prywatnosci', 'privacy-policy'], true)) {
        return $content;
    }

    $is_english = football_shop_is_english();
    $contact = football_shop_demo_privacy_contact_email();
    $contact_link = $contact
        ? '<a href="mailto:' .
            esc_attr(antispambot($contact)) .
            '">' .
            esc_html(antispambot($contact)) .
            '</a>'
        : '';

    if ($is_english) {
        return '<section class="legal-page__demo-notice"><p class="legal-page__eyebrow">FOOTBALLSHIRTS DEMONSTRATION</p><p><strong>This website is a portfolio demonstration, not an active store.</strong> It does not accept real orders, payments or deliveries, and checkout cannot change stock.</p></section><section><h2>1. Controller and purpose</h2><p>The controller is the owner of the FootballShirts demonstration. ' .
            ($contact_link
                ? 'For privacy matters, contact ' . $contact_link . '.'
                : 'Contact details will be published here before public release.') .
            ' The site is used solely to present a website implementation and its sample customer journey.</p><h2>2. Data processed in the demonstration</h2><p>The checkout form is visual only. Its values are not used to create an order, customer profile, payment or delivery. Visitors should not enter real personal, address or card information. Registration, profile editing, saved addresses and payment methods are disabled.</p><p>The shared test account is read-only and maintained by the site owner. Do not add any personal information to it.</p><h2>3. Necessary local storage and cookies</h2><p>The site uses only essential technical storage: WooCommerce session and cart cookies, a sign-in session cookie after using the test account, and a local browser preference recording the cookie-banner choice. They are required for the displayed cart, sign-in state and security. The demonstration does not use analytics, advertising, profiling or social-media tracking cookies.</p><h2>4. Technical logs and recipients</h2><p>The local hosting environment may process limited technical connection data in server logs to operate and secure the demonstration. The theme does not intentionally save checkout, address or payment data. Failed login messages are recorded without a username or IP address in the message.</p><h2>5. Retention and your rights</h2><p>Essential session data expires under the browser and WooCommerce session settings. The cookie preference remains in the browser until it is cleared. You may request access, rectification, erasure, restriction or object to processing where applicable, and may lodge a complaint with the President of the Polish Personal Data Protection Office (UODO).</p><h2>6. Changes</h2><p>This policy describes the current demonstration configuration. Before any production launch, it must be replaced with a policy matching the actual controller, hosting, payments, deliveries and chosen analytics tools.</p></section>';
    }

    return '<section class="legal-page__demo-notice"><p class="legal-page__eyebrow">DEMONSTRACJA FOOTBALLSHIRTS</p><p><strong>Ta strona jest projektem demonstracyjnym do portfolio, a nie aktywnym sklepem.</strong> Nie przyjmuje prawdziwych zamówień, płatności ani dostaw, a checkout nie może zmienić stanu magazynowego.</p></section><section><h2>1. Administrator i cel</h2><p>Administratorem jest właściciel demonstracji FootballShirts. ' .
        ($contact_link
            ? 'W sprawach prywatności skontaktuj się: ' . $contact_link . '.'
            : 'Dane kontaktowe zostaną opublikowane w tym miejscu przed publicznym udostępnieniem projektu.') .
        ' Strona służy wyłącznie prezentacji realizacji strony oraz przykładowej ścieżki klienta.</p><h2>2. Dane w demonstracji</h2><p>Formularz checkoutu ma wyłącznie charakter wizualny. Jego wartości nie są używane do utworzenia zamówienia, profilu klienta, płatności ani dostawy. Nie wpisuj prawdziwych danych osobowych, adresowych ani danych karty. Rejestracja, edycja profilu, zapis adresów i metod płatności są wyłączone.</p><p>Wspólne konto testowe działa w trybie tylko do odczytu i jest utrzymywane przez właściciela strony. Nie dodawaj do niego żadnych danych osobowych.</p><h2>3. Niezbędne cookies i pamięć lokalna</h2><p>Strona korzysta wyłącznie z niezbędnych mechanizmów technicznych: cookies sesji i koszyka WooCommerce, cookie sesji logowania po użyciu konta testowego oraz zapisu w pamięci przeglądarki informującego o wyborze w banerze cookies. Są one konieczne do działania widocznego koszyka, stanu logowania i bezpieczeństwa. Demonstracja nie używa cookies analitycznych, reklamowych, profilujących ani śledzących mediów społecznościowych.</p><h2>4. Logi techniczne i odbiorcy</h2><p>Lokalne środowisko hostingowe może przetwarzać ograniczone dane techniczne połączenia w logach serwera, aby utrzymać działanie i bezpieczeństwo demonstracji. Motyw nie zapisuje celowo danych z checkoutu, adresów ani danych płatniczych. Komunikaty o nieudanych logowaniach są zapisywane bez nazwy użytkownika i adresu IP w treści komunikatu.</p><h2>5. Okres przechowywania i prawa</h2><p>Niezbędne dane sesji wygasają zgodnie z ustawieniami przeglądarki i sesji WooCommerce. Wybór w banerze cookies pozostaje w przeglądarce do jego wyczyszczenia. W stosownym zakresie możesz żądać dostępu, sprostowania, usunięcia, ograniczenia przetwarzania lub wnieść sprzeciw, a także złożyć skargę do Prezesa Urzędu Ochrony Danych Osobowych.</p><h2>6. Zmiany</h2><p>Dokument opisuje aktualną konfigurację demonstracji. Przed uruchomieniem sprzedaży musi zostać zastąpiony polityką odpowiadającą rzeczywistemu administratorowi, hostingowi, płatnościom, dostawom i użytym narzędziom analitycznym.</p></section>';
}
add_filter('the_content', 'football_shop_render_demo_privacy_policy', 45);
