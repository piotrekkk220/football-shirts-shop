<?php
defined('ABSPATH') || exit();

/** Minimal, local-only consent banner shown on first visit. */
function football_shop_render_cookie_consent(): void {
    if (is_admin()) {
        return;
    }
    $is_english = function_exists('football_shop_is_english') && football_shop_is_english();
    $privacy_page_id = (int) get_option('wp_page_for_privacy_policy');
    if ($is_english && function_exists('pll_get_post')) {
        $translated_privacy_page_id = (int) pll_get_post($privacy_page_id, 'en');
        if ($translated_privacy_page_id > 0) {
            $privacy_page_id = $translated_privacy_page_id;
        }
    }
    $privacy_url = get_permalink($privacy_page_id);
    ?>
    <section class="football-shop-consent" id="football-shop-consent" role="dialog" aria-modal="false" aria-labelledby="football-shop-consent-title" aria-describedby="football-shop-consent-description" hidden>
        <div class="football-shop-consent__content">
            <p class="football-shop-consent__eyebrow"><?php echo esc_html(
                $is_english ? 'Privacy' : 'Prywatność',
            ); ?></p>
            <h2 id="football-shop-consent-title"><?php echo esc_html(
                $is_english ? 'Cookie settings' : 'Ustawienia plików cookies',
            ); ?></h2>
            <p id="football-shop-consent-description"><?php echo esc_html(
                $is_english
                    ? 'We use only necessary cookies for the cart, sign-in and security in this demonstration. We do not run analytics or advertising cookies.'
                    : 'W tej demonstracji używamy wyłącznie niezbędnych cookies do działania koszyka, logowania i bezpieczeństwa. Nie używamy cookies analitycznych ani reklamowych.',
            ); ?></p>
            <p><a href="<?php echo esc_url($privacy_url); ?>"><?php echo esc_html(
    $is_english ? 'Privacy policy' : 'Polityka prywatności',
); ?></a></p>
            <div class="football-shop-consent__actions">
                <button type="button" class="football-shop-consent__necessary"><?php echo esc_html(
                    $is_english ? 'Continue with necessary cookies' : 'Kontynuuj z niezbędnymi cookies',
                ); ?></button>
                <button type="button" class="football-shop-consent__accept"><?php echo esc_html(
                    $is_english ? 'Accept and continue' : 'Akceptuję i kontynuuję',
                ); ?></button>
            </div>
        </div>
    </section>
    <script>
    (() => {
      const consent = document.querySelector('#football-shop-consent');
      if (consent) {
        const consentKey = 'football_shop_cookie_consent';
        let savedConsent;
        try { savedConsent = window.localStorage.getItem(consentKey); } catch {}
        if (!savedConsent) {
          consent.hidden = false;
        } else {
          document.documentElement.dataset.cookieConsent = savedConsent;
        }
        const saveConsent = (level) => {
          try { window.localStorage.setItem(consentKey, level); } catch {}
          consent.hidden = true;
          document.documentElement.dataset.cookieConsent = level;
        };
        consent
          .querySelector('.football-shop-consent__necessary')
          ?.addEventListener('click', () => saveConsent('necessary'));
        consent
          .querySelector('.football-shop-consent__accept')
          ?.addEventListener('click', () => saveConsent('all'));
      }
    })();
    </script>
    <?php
}
add_action('wp_body_open', 'football_shop_render_cookie_consent', 5);
