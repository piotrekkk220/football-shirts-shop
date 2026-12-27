document.addEventListener('DOMContentLoaded', () => {
  const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
  const mobileNavigation = document.querySelector('#site-primary-navigation');
  const closeMobileMenu = (restoreFocus = false) => {
    if (!mobileMenuToggle || !mobileNavigation) return;
    mobileMenuToggle.setAttribute('aria-expanded', 'false');
    mobileNavigation.classList.remove('is-open');
    document.body.classList.remove('mobile-navigation-open');
    if (restoreFocus) mobileMenuToggle.focus();
  };
  if (mobileMenuToggle && mobileNavigation) {
    mobileMenuToggle.addEventListener('click', () => {
      const isOpen = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
      mobileMenuToggle.setAttribute('aria-expanded', String(!isOpen));
      mobileNavigation.classList.toggle('is-open', !isOpen);
      document.body.classList.toggle('mobile-navigation-open', !isOpen);
    });
    mobileNavigation.addEventListener('click', (event) => {
      if (event.target.closest('a')) closeMobileMenu(false);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && mobileNavigation.classList.contains('is-open')) closeMobileMenu(true);
    });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768) closeMobileMenu(false);
    });
  }
});
