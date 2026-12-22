<?php
/**
 * Fallback template for standard pages and posts.
 */

get_header();
$legal_slugs = [
    'regulamin',
    'polityka-prywatnosci',
    'zwroty-i-reklamacje',
    'dostawa-i-platnosci',
    'terms-and-conditions',
    'privacy-policy',
    'returns-and-complaints',
    'delivery-and-payments',
];
?>
<main id="main-content" class="site-main container">
    <?php if (have_posts()): ?>
        <?php while (have_posts()):
            the_post(); ?>
            <?php $is_legal_page = is_page($legal_slugs); ?>
            <article <?php post_class($is_legal_page ? 'legal-page' : ''); ?>>
                <?php if ($is_legal_page): ?>
                    <header class="legal-page__header">
                        <p class="legal-page__eyebrow"><?php esc_html_e(
                            'Informacje dla klienta',
                            'football-shop',
                        ); ?></p>
                        <h1><?php the_title(); ?></h1>
                        <p><?php esc_html_e(
                            'Najważniejsze zasady zakupów, dostawy oraz obsługi posprzedażowej w FootballShirts.',
                            'football-shop',
                        ); ?></p>
                    </header>
                <?php endif; ?>
                <div class="<?php echo $is_legal_page ? 'legal-page__content' : 'page-content'; ?>">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php
        endwhile; ?>
    <?php else: ?>
        <p><?php esc_html_e('Brak treści do wyświetlenia.', 'football-shop'); ?></p>
    <?php endif; ?>
</main>
<?php get_footer();
