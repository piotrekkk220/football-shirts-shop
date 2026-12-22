<?php

if (!defined('ABSPATH')) {
    exit();
}

get_header();
?>

<main id="main-content" class="site-main container not-found-page">
    <section class="not-found-page__content">
        <p class="not-found-page__code" aria-hidden="true">404</p>
        <h1><?php esc_html_e('Nie znaleziono strony', 'football-shop'); ?></h1>
        <p><?php esc_html_e(
            'Podany adres nie istnieje albo strona została przeniesiona. Wróć do sklepu lub wyszukaj produkt.',
            'football-shop',
        ); ?></p>
        <div class="not-found-page__actions">
            <a class="not-found-page__button" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e(
    'Wróć do sklepu',
    'football-shop',
); ?></a>
        </div>
        <div class="not-found-page__search">
            <?php echo get_product_search_form(false); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
