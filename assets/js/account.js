document.addEventListener('DOMContentLoaded', () => {
  let logoutTrigger = null;
  const getLogoutModal = () => document.querySelector('#football-shop-logout-confirm');
  const closeLogoutModal = () => {
    const modal = getLogoutModal();
    if (!modal) return;
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('logout-confirm-open');
    logoutTrigger?.focus();
  };
  const openLogoutModal = (logoutLink) => {
    let modal = getLogoutModal();
    logoutTrigger = logoutLink;
    if (!modal) {
      modal = document.createElement('div');
      modal.className = 'football-shop-logout-confirm';
      modal.id = 'football-shop-logout-confirm';
      modal.setAttribute('aria-hidden', 'true');
      const isEnglish = document.documentElement.lang.toLowerCase().startsWith('en');
      const copy = isEnglish
        ? {
            close: 'Close logout confirmation',
            account: 'Your account',
            title: 'Log out?',
            message: 'Your session on this device will be ended.',
            cancel: 'Cancel',
            confirm: 'Log out',
          }
        : {
            close: 'Zamknij potwierdzenie wylogowania',
            account: 'Twoje konto',
            title: 'Wylogować się?',
            message: 'Twoja sesja na tym urządzeniu zostanie zakończona.',
            cancel: 'Anuluj',
            confirm: 'Wyloguj się',
          };
      modal.innerHTML = `<button class="football-shop-logout-confirm__backdrop" type="button" aria-label="${copy.close}"></button><section class="football-shop-logout-confirm__dialog" role="dialog" aria-modal="true" aria-labelledby="football-shop-logout-confirm-title"><button class="football-shop-logout-confirm__close" type="button" aria-label="${copy.close}">×</button><p class="football-shop-logout-confirm__eyebrow">${copy.account}</p><h2 id="football-shop-logout-confirm-title">${copy.title}</h2><p>${copy.message}</p><div class="football-shop-logout-confirm__actions"><button class="football-shop-logout-confirm__cancel" type="button">${copy.cancel}</button><a class="football-shop-logout-confirm__confirm" href="#">${copy.confirm}</a></div></section>`;
      document.body.appendChild(modal);
      modal.addEventListener('click', (event) => {
        if (
          event.target.closest(
            '.football-shop-logout-confirm__backdrop, .football-shop-logout-confirm__close, .football-shop-logout-confirm__cancel',
          )
        )
          closeLogoutModal();
      });
    }
    modal.querySelector('.football-shop-logout-confirm__confirm').href = logoutLink.href;
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('logout-confirm-open');
    modal.querySelector('.football-shop-logout-confirm__cancel').focus();
  };
  document.addEventListener('click', (event) => {
    const logoutLink = event.target.closest(
      '.woocommerce-MyAccount-navigation-link--customer-logout a, .football-shop-static-account__logout a',
    );
    if (!logoutLink) return;
    event.preventDefault();
    openLogoutModal(logoutLink);
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && getLogoutModal()?.getAttribute('aria-hidden') === 'false')
      closeLogoutModal();
  });

  const staticAccount = document.querySelector('.football-shop-static-account');
  if (staticAccount) {
    const tabs = [...staticAccount.querySelectorAll('[data-demo-account-tab]')];
    const panels = [...staticAccount.querySelectorAll('[data-demo-account-panel]')];
    const activateTab = (selectedTab) => {
      const selectedId = selectedTab.dataset.demoAccountTab;
      tabs.forEach((tab) => {
        const isSelected = tab === selectedTab;
        tab.setAttribute('aria-selected', String(isSelected));
        tab.tabIndex = isSelected ? 0 : -1;
        tab.closest('li')?.classList.toggle('is-active', isSelected);
      });
      panels.forEach((panel) => {
        panel.hidden = panel.dataset.demoAccountPanel !== selectedId;
      });
    };
    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => activateTab(tab));
      tab.addEventListener('keydown', (event) => {
        const keys = ['ArrowDown', 'ArrowRight', 'ArrowUp', 'ArrowLeft', 'Home', 'End'];
        if (!keys.includes(event.key)) return;
        event.preventDefault();
        let nextIndex = index;
        if (event.key === 'ArrowDown' || event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
        if (event.key === 'ArrowUp' || event.key === 'ArrowLeft')
          nextIndex = (index - 1 + tabs.length) % tabs.length;
        if (event.key === 'Home') nextIndex = 0;
        if (event.key === 'End') nextIndex = tabs.length - 1;
        tabs[nextIndex].focus();
        activateTab(tabs[nextIndex]);
      });
    });
  }
});
