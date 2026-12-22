<?php
/**
 * Szablon strony głównej (Front Page)
 */

get_header(); ?>

<main id="main-content" class="site-main front-page-main">
    <?php if (have_posts()):
        while (have_posts()):
            the_post();
            if ('jest' !== trim(wp_strip_all_tags(get_the_content()))) {
                the_content();
            }
        endwhile;
    endif; ?>
</main>

<?php get_footer();
