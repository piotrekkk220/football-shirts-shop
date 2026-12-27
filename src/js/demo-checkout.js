document.addEventListener('DOMContentLoaded', () => {
  const checkoutForm = document.querySelector('form.checkout');
  const checkoutResult = document.querySelector('#football-shop-demo-checkout-result');
  if (checkoutForm && checkoutResult) {
    document.addEventListener(
      'submit',
      (event) => {
        if (event.target !== checkoutForm) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        checkoutResult.hidden = false;
        checkoutResult.focus({ preventScroll: true });
        checkoutResult.scrollIntoView({ behavior: 'smooth', block: 'center' });
      },
      true,
    );
  }
});
