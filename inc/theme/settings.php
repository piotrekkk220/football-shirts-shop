<?php
defined('ABSPATH') || exit();

function football_shop_register_company_settings(): void {
    register_setting('football_shop_company_settings', 'football_shop_company_phone', [
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    register_setting('football_shop_company_settings', 'football_shop_company_email', [
        'sanitize_callback' => 'sanitize_email',
    ]);

    register_setting('football_shop_company_settings', 'football_shop_company_address', [
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    register_setting('football_shop_company_settings', 'football_shop_company_hours', [
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    register_setting('football_shop_company_settings', 'football_shop_company_shipping_info', [
        'sanitize_callback' => 'sanitize_text_field',
    ]);
}
add_action('admin_init', 'football_shop_register_company_settings');

function football_shop_add_company_settings_page(): void {
    add_options_page(
        'Dane sklepu',
        'Dane sklepu',
        'manage_options',
        'football-shop-settings',
        'football_shop_render_company_settings_page',
    );
}
add_action('admin_menu', 'football_shop_add_company_settings_page');

function football_shop_render_company_settings_page(): void {
    ?>
    <div class="wrap">
        <h1>Dane sklepu i kontakt</h1>

        <form method="post" action="options.php">
            <?php settings_fields('football_shop_company_settings'); ?>

            <table class="form-table">
                <tr>
                    <th><label for="football_shop_company_phone">Infolinia / Telefon</label></th>
                    <td>
                        <input class="regular-text" id="football_shop_company_phone" name="football_shop_company_phone" type="text"
                            value="<?php echo esc_attr(get_option('football_shop_company_phone', '')); ?>">
                    </td>
                </tr>

                <tr>
                    <th><label for="football_shop_company_email">E-mail kontaktowy</label></th>
                    <td>
                        <input class="regular-text" id="football_shop_company_email" name="football_shop_company_email" type="email"
                            value="<?php echo esc_attr(get_option('football_shop_company_email', '')); ?>">
                    </td>
                </tr>

                <tr>
                    <th><label for="football_shop_company_address">Adres siedziby</label></th>
                    <td>
                        <input class="regular-text" id="football_shop_company_address" name="football_shop_company_address" type="text"
                            value="<?php echo esc_attr(get_option('football_shop_company_address', '')); ?>">
                    </td>
                </tr>

                <tr>
                    <th><label for="football_shop_company_hours">Godziny pracy infolinii</label></th>
                    <td>
                        <input class="regular-text" id="football_shop_company_hours" name="football_shop_company_hours" type="text"
                            value="<?php echo esc_attr(get_option('football_shop_company_hours', '')); ?>">
                    </td>
                </tr>

                <tr>
                    <th><label for="football_shop_company_shipping_info">Informacje o wysyłce (np. Wysyłka w 24h)</label></th>
                    <td>
                        <input class="regular-text" id="football_shop_company_shipping_info" name="football_shop_company_shipping_info" type="text"
                            value="<?php echo esc_attr(get_option('football_shop_company_shipping_info', '')); ?>">
                    </td>
                </tr>
            </table>

            <?php submit_button('Zapisz dane sklepu'); ?>
        </form>
    </div>
    <?php
}
/** Keep the visible transactional sender consistent with the store contact details. SMTP transport is configured by the hosting provider. */
add_filter('wp_mail_from', static function (string $from): string {
    return sanitize_email(get_option('football_shop_company_email', $from)) ?: $from;
});
add_filter('wp_mail_from_name', static function (string $name): string {
    return get_bloginfo('name') ?: $name;
});
