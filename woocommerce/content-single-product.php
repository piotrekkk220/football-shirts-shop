<?php
/**
 * Custom single-product content while preserving WooCommerce extension hooks.
 */

if (!defined('ABSPATH')) {
    exit;
}

global $product;

if (empty($product) || !$product->is_visible()) {
    return;
}

do_action('woocommerce_before_single_product');
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class('single-product-wrapper', $product); ?>>
    <div class="product-gallery-col">
        <?php do_action('woocommerce_before_single_product_summary'); ?>
    </div>

    <div class="product-info-col">
        <h1 class="product-title"><?php the_title(); ?></h1>
        <div class="product-price"><?php echo wp_kses_post($product->get_price_html()); ?></div>

        <?php $attributes = $product->get_attributes(); ?>
        <?php if ($attributes): ?>
            <div class="product-custom-attributes">
                <?php foreach ($attributes as $attribute): ?>
                    <?php if (!$attribute->get_visible()) { continue; } ?>
                    <?php
                    $name = wc_attribute_label($attribute->get_name());
                    $raw_values = $attribute->is_taxonomy()
                        ? wp_get_post_terms($product->get_id(), $attribute->get_name(), ['fields' => 'names'])
                        : $attribute->get_options();
                    $values = implode(', ', array_map('football_shop_translate_product_value', $raw_values));
                    ?>
                    <div class="product-attribute-tag"><span class="attr-label"><?php echo esc_html($name); ?>:</span> <span class="attr-value"><?php echo esc_html($values); ?></span></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($product->get_short_description()): ?>
            <div class="product-short-description"><?php echo wp_kses_post(wpautop($product->get_short_description())); ?></div>
        <?php endif; ?>

        <div class="product-add-to-cart-section"><?php woocommerce_template_single_add_to_cart(); ?></div>
        <?php woocommerce_template_single_meta(); ?>
        <?php do_action('woocommerce_single_product_summary'); ?>
    </div>
</div>

<div class="product-bottom-section">
    <?php if (get_the_content()): ?>
        <div class="product-full-description"><?php the_content(); ?></div>
    <?php endif; ?>
    <div class="related-products-section"><?php do_action('woocommerce_after_single_product_summary'); ?></div>
</div>

<?php do_action('woocommerce_after_single_product'); ?>
