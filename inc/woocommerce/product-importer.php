<?php
defined('ABSPATH') || exit();

function football_shop_importer_page(): void {
    add_management_page(
        'Import produktów CSV',
        'Import produktów CSV',
        'manage_woocommerce',
        'football-shop-import',
        'football_shop_importer_view',
    );
}
add_action('admin_menu', 'football_shop_importer_page');

function football_shop_importer_view(): void {
    ?>
    <div class="wrap"><h1>Import produktów CSV</h1><p>Wgraj plik CSV z kolumnami: nazwa, marka, klub, liga, sezon, rozmiar, stan, kategorie, cena_pln, dostepnosc, obraz_plik, url_zrodlowy.</p><form method="post" action="<?php echo esc_url(
     admin_url('admin-post.php'),
 ); ?>" enctype="multipart/form-data"><?php wp_nonce_field(
    'football_shop_import_products',
); ?><input type="hidden" name="action" value="football_shop_import_products"><input type="file" name="products_csv" accept=".csv,text/csv" required> <?php submit_button(
    'Importuj produkty i obrazy WebP',
    'primary',
    'submit',
    false,
); ?></form></div>
    <?php
}

function football_shop_csv_value(array $row, string $key): string {
    return isset($row[$key]) ? trim((string) $row[$key]) : '';
}
function football_shop_import_product_attribute(
    string $label,
    string $column,
    array $row,
): ?WC_Product_Attribute {
    $value = football_shop_csv_value($row, $column);
    if (!$value) {
        return null;
    }

    $taxonomy_map = [
        'marka' => 'pa_marka',
        'klub' => 'pa_druzyna',
        'sezon' => 'pa_sezon',
        'rozmiar' => 'pa_rozmiar',
    ];
    $taxonomy = $taxonomy_map[$column] ?? '';
    $attribute = new WC_Product_Attribute();

    if ($taxonomy && taxonomy_exists($taxonomy)) {
        $term = term_exists($value, $taxonomy);
        if (!$term) {
            $term = wp_insert_term($value, $taxonomy);
        }
        if (!is_wp_error($term)) {
            $attribute->set_id((int) wc_attribute_taxonomy_id_by_name($taxonomy));
            $attribute->set_name($taxonomy);
            $attribute->set_options([(int) (is_array($term) ? $term['term_id'] : $term)]);
            $attribute->set_visible(true);
            return $attribute;
        }
    }

    $attribute->set_name($label);
    $attribute->set_options([$value]);
    $attribute->set_visible(true);
    return $attribute;
}
function football_shop_import_product_image(string $relative_path, int $product_id): int {
    $relative_path = ltrim(str_replace('\\', '/', $relative_path), '/');
    if (!str_starts_with($relative_path, 'assets/imported-products/')) {
        return 0;
    }
    $source = get_template_directory() . '/' . $relative_path;
    if (!is_file($source)) {
        return 0;
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam(basename($source));
    if (!$tmp || !copy($source, $tmp)) {
        return 0;
    }
    $attachment_id = media_handle_sideload(['name' => basename($source), 'tmp_name' => $tmp], $product_id);
    if (is_wp_error($attachment_id)) {
        @unlink($tmp);
        return 0;
    }
    return (int) $attachment_id;
}
function football_shop_import_products(): void {
    if (!current_user_can('manage_woocommerce')) {
        wp_die('Brak uprawnień.');
    }
    check_admin_referer('football_shop_import_products');
    if (empty($_FILES['products_csv']['tmp_name'])) {
        wp_die('Nie wybrano pliku CSV.');
    }
    $handle = fopen($_FILES['products_csv']['tmp_name'], 'r');
    $headers = fgetcsv($handle, 0, ',');
    $headers = array_map(
        static fn($value) => preg_replace('/^\xEF\xBB\xBF/', '', trim((string) $value)),
        $headers ?: [],
    );
    $created = 0;
    $updated = 0;
    $errors = 0;
    while (($values = fgetcsv($handle, 0, ',')) !== false) {
        if (count($values) !== count($headers)) {
            $errors++;
            continue;
        }
        $row = array_combine($headers, $values);
        $name = football_shop_csv_value($row, 'nazwa');
        $source = football_shop_csv_value($row, 'url_zrodlowy');
        if (!$name || !$source) {
            $errors++;
            continue;
        }
        $existing = get_posts([
            'post_type' => 'product',
            'posts_per_page' => 1,
            'fields' => 'ids',
            'meta_key' => '_football_shop_source_url',
            'meta_value' => $source,
        ]);
        $product = $existing ? wc_get_product((int) $existing[0]) : new WC_Product_Simple();
        if (!$product) {
            $errors++;
            continue;
        }
        $is_new = !$product->get_id();
        $product->set_name($name);
        $product->set_status('draft');
        $product->set_regular_price(football_shop_csv_value($row, 'cena_pln'));
        $product->set_catalog_visibility('visible');
        $product_id = $product->save();
        update_post_meta($product_id, '_football_shop_source_url', esc_url_raw($source));
        $categories = array_filter(
            array_unique(
                array_merge(explode('|', football_shop_csv_value($row, 'kategorie')), [
                    football_shop_csv_value($row, 'klub'),
                    football_shop_csv_value($row, 'liga'),
                ]),
            ),
        );
        $category_ids = [];
        foreach ($categories as $category) {
            $term = term_exists(trim($category), 'product_cat');
            if (!$term) {
                $term = wp_insert_term(trim($category), 'product_cat');
            }
            if (!is_wp_error($term)) {
                $category_ids[] = (int) (is_array($term) ? $term['term_id'] : $term);
            }
        }
        wp_set_object_terms($product_id, $category_ids, 'product_cat');
        $attributes = [];
        foreach (
            [
                'Marka' => 'marka',
                'Klub' => 'klub',
                'Liga' => 'liga',
                'Sezon' => 'sezon',
                'Rozmiar' => 'rozmiar',
                'Stan' => 'stan',
            ]
            as $label => $column
        ) {
            $attribute = football_shop_import_product_attribute($label, $column, $row);
            if ($attribute) {
                $attributes[] = $attribute;
            }
        }
        $product->set_attributes($attributes);
        $product->save();
        if (
            !$product->get_image_id() &&
            ($image = football_shop_import_product_image(
                football_shop_csv_value($row, 'obraz_plik'),
                $product_id,
            ))
        ) {
            $product->set_image_id($image);
            $product->save();
        }
        $is_new ? $created++ : $updated++;
    }
    fclose($handle);
    wp_safe_redirect(
        add_query_arg(
            [
                'page' => 'football-shop-import',
                'created' => $created,
                'updated' => $updated,
                'errors' => $errors,
            ],
            admin_url('tools.php'),
        ),
    );
    exit();
}
add_action('admin_post_football_shop_import_products', 'football_shop_import_products');
