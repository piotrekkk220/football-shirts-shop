document.addEventListener('DOMContentLoaded', () => {
  const selector = '.football-shop-cart-drawer';
  let lastFocusedElement = null;
  const getDrawer = () => document.querySelector(selector);
  const closeCartDrawer = () => {
    const drawer = getDrawer();
    if (!drawer) return;
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('cart-drawer-open');
    const toggle = document.querySelector('.cart-drawer-toggle');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
    if (lastFocusedElement instanceof HTMLElement) lastFocusedElement.focus();
  };
  const openCartDrawer = () => {
    const drawer = getDrawer();
    if (!drawer) return;
    lastFocusedElement = document.activeElement;
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('cart-drawer-open');
    const toggle = document.querySelector('.cart-drawer-toggle');
    if (toggle) toggle.setAttribute('aria-expanded', 'true');
    drawer.querySelector('.football-shop-cart-drawer__close')?.focus();
  };
  document.addEventListener('click', (event) => {
    if (event.target.closest('.cart-drawer-toggle')) openCartDrawer();
    if (event.target.closest('.football-shop-cart-drawer__close, .football-shop-cart-drawer__backdrop'))
      closeCartDrawer();
  });
  document.addEventListener('keydown', (event) => {
    const drawer = getDrawer();
    if (event.key === 'Escape' && drawer?.getAttribute('aria-hidden') === 'false') closeCartDrawer();
    if (event.key === 'Tab' && drawer?.getAttribute('aria-hidden') === 'false') {
      const focusable = [
        ...drawer.querySelectorAll(
          'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled])',
        ),
      ].filter((element) => element.tabIndex >= 0);
      if (!focusable.length) return;
      const first = focusable[0],
        last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  });
  window.jQuery?.(document.body).on('added_to_cart', () => window.setTimeout(openCartDrawer, 0));
  window.jQuery?.(document.body).on('removed_from_cart', () => {
    if (document.body.classList.contains('cart-drawer-open')) window.setTimeout(openCartDrawer, 0);
  });

  const $ = window.jQuery;
  if (!$ || !window.wc_add_to_cart_params) return;
  $('.variations_form').each(function () {
    const button = this.querySelector('.single_add_to_cart_button');
    if (!button) return;
    const syncButton = () => {
      button.disabled = button.classList.contains('disabled') || button.dataset.pending === 'true';
    };
    new MutationObserver(syncButton).observe(button, { attributes: true, attributeFilter: ['class'] });
    syncButton();
  });

  $('.product-add-to-cart-section form.cart').on('submit', function (event) {
    const button = $(this).find('.single_add_to_cart_button');
    const id = this.elements.variation_id?.value || this.elements['add-to-cart']?.value;
    if (
      event.isDefaultPrevented() ||
      !Number(id) ||
      button.is('.disabled') ||
      this.querySelector('.group_table')
    )
      return;
    event.preventDefault();
    if (button.prop('disabled')) return;
    button.attr('data-pending', 'true').prop('disabled', true);
    $.post(wc_add_to_cart_params.wc_ajax_url.replace('%%endpoint%%', 'add_to_cart'), {
      product_id: id,
      quantity: this.elements.quantity?.value || 1,
    })
      .done((data) => {
        if (data.error) return location.assign(data.product_url);
        $(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash, button]);
      })
      .fail(() => location.assign(wc_add_to_cart_params.cart_url))
      .always(() => button.removeAttr('data-pending').prop('disabled', button.is('.disabled')));
  });
  let update;
  $(document.body).on('change', '.woocommerce-cart-form .qty', function () {
    clearTimeout(update);
    if (this.checkValidity())
      update = setTimeout(() => {
        $('.woocommerce-cart-form [name=update_cart]').prop('disabled', false).trigger('click');
      }, 400);
  });
  $(document.body).on('updated_wc_div', () => {
    if (!window.wc_cart_fragments_params) {
      $.post(wc_add_to_cart_params.wc_ajax_url.replace('%%endpoint%%', 'get_refreshed_fragments')).done(
        (data) => $.each(data.fragments, (selector, html) => $(selector).replaceWith(html)),
      );
    }
  });
});
