<?php
if (!defined('ABSPATH')) {
    exit();
} ?>

<div class="footer-copyright">
    <div class="container">
        <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php echo esc_html(
    football_shop_is_english() ? 'All rights reserved.' : 'Wszelkie prawa zastrzeżone.',
); ?></p>
    </div>
</div>
