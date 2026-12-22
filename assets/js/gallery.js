document.addEventListener('DOMContentLoaded', () => {
  const gallery = document.querySelector('.woocommerce-product-gallery');
  if (!gallery) return;
  const initThumbsSlider = () => {
    const thumbs = gallery.querySelector('.flex-control-thumbs');
    if (!thumbs || gallery.classList.contains('has-thumb-arrows')) return;
    gallery.classList.add('has-thumb-arrows');
    const wrapper = document.createElement('div');
    wrapper.className = 'product-thumbs-container';
    thumbs.parentNode.insertBefore(wrapper, thumbs);
    wrapper.appendChild(thumbs);
    const galleryControls = document.documentElement.lang.toLowerCase().startsWith('en')
      ? [
          ['prev', 'Previous images', -160],
          ['next', 'Next images', 160],
        ]
      : [
          ['prev', 'Poprzednie zdjęcia', -160],
          ['next', 'Następne zdjęcia', 160],
        ];
    galleryControls.forEach(([name, label, left]) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = `gallery-thumb-arrow ${name}`;
      button.setAttribute('aria-label', label);
      button.textContent = name === 'prev' ? '‹' : '›';
      button.addEventListener('click', () => thumbs.scrollBy({ left, behavior: 'smooth' }));
      wrapper[name === 'prev' ? 'insertBefore' : 'appendChild'](button, thumbs);
    });
  };
  initThumbsSlider();
  new MutationObserver(initThumbsSlider).observe(gallery, { childList: true, subtree: true });
});
