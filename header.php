<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="<?php echo function_exists('is_woocommerce') && is_woocommerce() ? '#main' : '#main-content'; ?>">
    <?php esc_html_e('Przejdź do treści', 'football-shop'); ?>
</a>

<header class="site-header">
    <?php get_template_part('template-parts/header/top-bar'); ?>
    <?php get_template_part('template-parts/header/navigation'); ?>
</header>
