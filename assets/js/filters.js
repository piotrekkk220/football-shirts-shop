document.addEventListener('DOMContentLoaded', () => {
  const shopSidebar = document.querySelector('.shop-sidebar');
  if (shopSidebar) {
    const filtersToggle = document.createElement('button');
    const isEnglish = document.documentElement.lang.toLowerCase().startsWith('en');
    filtersToggle.type = 'button';
    filtersToggle.className = 'shop-filters-toggle';
    filtersToggle.innerHTML = `<span aria-hidden="true">☷</span>${isEnglish ? 'Filters' : 'Filtry'}`;
    if (!shopSidebar.id) shopSidebar.id = 'shop-sidebar-filters';
    filtersToggle.setAttribute('aria-controls', shopSidebar.id);
    filtersToggle.setAttribute('aria-expanded', 'false');
    shopSidebar.insertAdjacentElement('beforebegin', filtersToggle);
    const synchronizeFilters = () => {
      const onMobile = window.innerWidth <= 768;
      shopSidebar.classList.toggle('is-mobile-collapsible', onMobile);
      if (!onMobile) {
        shopSidebar.classList.remove('is-open');
        filtersToggle.setAttribute('aria-expanded', 'false');
      }
    };
    synchronizeFilters();
    filtersToggle.addEventListener('click', () => {
      const isOpen = shopSidebar.classList.toggle('is-open');
      filtersToggle.setAttribute('aria-expanded', String(isOpen));
    });
    window.addEventListener('resize', synchronizeFilters);
  }
  document.querySelectorAll('.shop-filter-price').forEach((filter) => {
    const minRange = filter.querySelector('.shop-filter-price__range--min');
    const maxRange = filter.querySelector('.shop-filter-price__range--max');
    const minInput = filter.querySelector('.shop-filter-price__input--min');
    const maxInput = filter.querySelector('.shop-filter-price__input--max');
    const ranges = filter.querySelector('.shop-filter-price__ranges');
    const ceiling = Number(filter.dataset.priceCeiling || 1000);
    const step = Number(minRange?.step || 10);
    if (!minRange || !maxRange || !minInput || !maxInput || !ranges) return;

    const read = (element, fallback) => {
      const value = String(element.value ?? '').trim();
      return value === '' || !Number.isFinite(Number(value)) ? fallback : Number(value);
    };
    const constrain = (minimum, maximum) => {
      const min = Math.max(0, Math.min(minimum, ceiling));
      const max = Math.max(min, Math.min(maximum, ceiling));
      return { min, max };
    };
    const draw = (minimum, maximum) => {
      const inset = 9;
      const usableWidth = Math.max(0, ranges.clientWidth - inset * 2);
      const minX = inset + (minimum / ceiling) * usableWidth;
      const maxX = inset + (maximum / ceiling) * usableWidth;
      ranges.style.setProperty('--price-range-min-x', `${minX}px`);
      ranges.style.setProperty('--price-range-max-x', `${maxX}px`);
    };
    const apply = (minimum, maximum) => {
      const values = constrain(minimum, maximum);
      minRange.value = String(values.min);
      maxRange.value = String(values.max);
      minInput.value = values.min > 0 ? String(values.min) : '';
      maxInput.value = values.max < ceiling ? String(values.max) : '';
      draw(values.min, values.max);
      return values;
    };
    const syncFromRanges = () => apply(read(minRange, 0), read(maxRange, ceiling));
    const syncFromInputs = () => apply(read(minInput, 0), read(maxInput, ceiling));
    const pointerValue = (event) => {
      const rect = ranges.getBoundingClientRect();
      const inset = 9;
      const ratio = Math.max(
        0,
        Math.min(1, (event.clientX - rect.left - inset) / Math.max(1, rect.width - inset * 2)),
      );
      return Math.round((ratio * ceiling) / step) * step;
    };
    const move = (event, handle) => {
      const currentMin = read(minRange, 0);
      const currentMax = read(maxRange, ceiling);
      const value = pointerValue(event);
      apply(
        handle === 'min' ? Math.min(value, currentMax) : currentMin,
        handle === 'max' ? Math.max(value, currentMin) : currentMax,
      );
    };
    const beginPointer = (event, handle) => {
      event.preventDefault();
      move(event, handle);
      const onMove = (moveEvent) => move(moveEvent, handle);
      const onEnd = () => {
        window.removeEventListener('pointermove', onMove);
        window.removeEventListener('pointerup', onEnd);
        window.removeEventListener('pointercancel', onEnd);
      };
      window.addEventListener('pointermove', onMove);
      window.addEventListener('pointerup', onEnd, { once: true });
      window.addEventListener('pointercancel', onEnd, { once: true });
    };

    ranges
      .querySelector('.shop-filter-price__handle--min')
      ?.addEventListener('pointerdown', (event) => beginPointer(event, 'min'));
    ranges
      .querySelector('.shop-filter-price__handle--max')
      ?.addEventListener('pointerdown', (event) => beginPointer(event, 'max'));
    ranges.addEventListener('pointerdown', (event) => {
      if (event.target.closest('.shop-filter-price__handle')) return;
      const currentMin = read(minRange, 0);
      const currentMax = read(maxRange, ceiling);
      const value = pointerValue(event);
      beginPointer(event, Math.abs(value - currentMin) <= Math.abs(value - currentMax) ? 'min' : 'max');
    });
    minRange.addEventListener('input', syncFromRanges);
    maxRange.addEventListener('input', syncFromRanges);
    minInput.addEventListener('change', syncFromInputs);
    maxInput.addEventListener('change', syncFromInputs);
    window.addEventListener('resize', () => draw(read(minRange, 0), read(maxRange, ceiling)));
    if ('ResizeObserver' in window) {
      new ResizeObserver(() => draw(read(minRange, 0), read(maxRange, ceiling))).observe(ranges);
    }
    draw(read(minRange, 0), read(maxRange, ceiling));
  });

  document.querySelectorAll('.shop-filter-list').forEach((list) => {
    const productList = list.matches('ul')
      ? list
      : list.querySelector('.woocommerce-widget-layered-nav-list, .product-categories') || list;
    const items = productList.querySelectorAll(':scope > li, :scope > .shop-filter-option');
    if (items.length <= 5) return;
    const isEnglish = document.documentElement.lang.toLowerCase().startsWith('en');
    const expandLabel = isEnglish ? 'Show more' : 'Zobacz więcej';
    const collapseLabel = isEnglish ? 'Show less' : 'Zobacz mniej';
    const hasHiddenSelection = [...items].slice(5).some((item) => item.querySelector('input:checked'));
    if (hasHiddenSelection) list.classList.add('is-expanded');
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'shop-filter-list__toggle';
    toggle.textContent = list.classList.contains('is-expanded') ? collapseLabel : expandLabel;
    toggle.setAttribute('aria-expanded', String(list.classList.contains('is-expanded')));
    toggle.addEventListener('click', () => {
      const expanded = list.classList.toggle('is-expanded');
      toggle.textContent = expanded ? collapseLabel : expandLabel;
      toggle.setAttribute('aria-expanded', String(expanded));
    });
    list.insertAdjacentElement('afterend', toggle);
  });
});
