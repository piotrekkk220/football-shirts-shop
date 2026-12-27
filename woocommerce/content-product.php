<?php
if (!defined('ABSPATH')) {
    exit();
}

global $product;

if (empty($product) || !$product->is_visible()) {
    return;
}
?>

<li <?php wc_product_class('shirt-card', $product); ?>>
    <!-- Odznaka (Promocja / Hit) -->
    <?php if ($product->is_on_sale()): ?>
        <span class="shirt-card__badge"><?php esc_html_e('Promocja', 'football-shop'); ?></span>
    <?php elseif ($product->is_featured()): ?>
        <span class="shirt-card__badge"><?php esc_html_e('Hit', 'football-shop'); ?></span>
    <?php endif; ?>

    <!-- Zdjęcie koszulki -->
    <a href="<?php the_permalink(); ?>" class="shirt-card__image" aria-label="<?php echo esc_attr(
    sprintf(__('Zobacz produkt: %s', 'football-shop'), get_the_title()),
); ?>">
        <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('football-shirt-card', ['alt' => get_the_title()]); ?>
        <?php else: ?>
            <img src="<?php echo esc_url(
                wc_placeholder_img_src('football-shirt-card'),
            ); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
        <?php endif; ?>
    </a>

    <!-- Treść karty -->
    <div class="shirt-card__content">
        <?php $heading = is_product() ? 'h3' : 'h2'; ?>
        <<?php echo $heading; ?> class="shirt-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </<?php echo $heading; ?>>

        <div class="shirt-card__price">
            <?php echo $product->get_price_html(); ?>
        </div>

        <a href="<?php echo esc_url(
            $product->add_to_cart_url(),
        ); ?>" class="shirt-card__btn<?php echo $product->is_type('simple')
    ? ' add_to_cart_button ajax_add_to_cart'
    : ''; ?>" data-quantity="1" data-product_id="<?php echo esc_attr(
    (string) $product->get_id(),
); ?>" data-product_sku="<?php echo esc_attr(
    $product->get_sku(),
); ?>" rel="nofollow" aria-label="<?php echo esc_attr($product->add_to_cart_description()); ?>">
            <?php echo esc_html($product->add_to_cart_text()); ?>
        </a>
    </div>
</li>
