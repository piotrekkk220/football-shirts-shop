document.addEventListener('DOMContentLoaded', () => {
  const searchButton = document.querySelector('.header-search-btn');
  const searchPanel = document.querySelector('#site-search');
  let searchCloseTimer = 0;
  const openSearch = () => {
    if (!searchButton || !searchPanel) return;
    window.clearTimeout(searchCloseTimer);
    searchPanel.hidden = false;
    searchPanel.classList.remove('is-closing');
    window.requestAnimationFrame(() => searchPanel.classList.add('is-open'));
    searchButton.setAttribute('aria-expanded', 'true');
    searchPanel.querySelector("input[type='search']")?.focus();
  };
  const closeSearch = (restoreFocus = true) => {
    if (!searchButton || !searchPanel || searchPanel.hidden) return;
    searchPanel.classList.remove('is-open');
    searchPanel.classList.add('is-closing');
    searchButton.setAttribute('aria-expanded', 'false');
    searchCloseTimer = window.setTimeout(() => {
      if (!searchPanel.classList.contains('is-open')) {
        searchPanel.hidden = true;
        searchPanel.classList.remove('is-closing');
      }
    }, 260);
    if (restoreFocus) searchButton.focus();
  };
  if (searchButton && searchPanel) {
    searchButton.addEventListener('click', () => (searchPanel.hidden ? openSearch() : closeSearch(false)));
    searchPanel.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeSearch();
    });
  }

  const input = document.querySelector('#site-search input[type=search]');
  if (input) {
    const results = document.createElement('div');
    results.className = 'shop-matches';
    results.setAttribute('aria-live', 'polite');
    input.form.after(results);
    input.autocomplete = 'off';
    let timer, request;
    input.addEventListener('input', () => {
      clearTimeout(timer);
      request?.abort();
      results.replaceChildren();
      const q = input.value.trim();
      if (q.length < 2 || q.length > 80) return;
      timer = setTimeout(async () => {
        request = new AbortController();
        const url = new URL(input.form.action);
        url.searchParams.set('wc-ajax', 'football_search');
        url.searchParams.set('q', q);
        url.searchParams.set('store_lang', document.documentElement.lang.slice(0, 2));
        try {
          const response = await fetch(url, { signal: request.signal });
          const products = await response.json();
          if (input.value.trim() !== q) return;
          if (!products.length)
            results.textContent = document.documentElement.lang.startsWith('en')
              ? 'No products found'
              : 'Brak produktów';
          for (const product of products) {
            const link = document.createElement('a');
            link.href = product.url;
            link.textContent = product.name;
            const price = document.createElement('strong');
            price.textContent = product.price;
            link.append(price);
            results.append(link);
          }
        } catch (error) {
          if (error.name !== 'AbortError') results.replaceChildren();
        }
      }, 280);
    });
  }
});
