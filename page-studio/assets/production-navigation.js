(() => {
  const hover = matchMedia('(min-width:851px) and (hover:hover)');
  function bind() {
    const nav = document.querySelector('.mm-nav');
    const button = document.querySelector('.mm-menu-toggle');
    if (!nav || nav.dataset.bound) return;
    nav.dataset.bound = '1';
    const items = [...nav.querySelectorAll('.mm-dropdown')];
    const close = except => items.forEach(item => {
      if (item !== except && !item.contains(except)) item.open = false;
    });
    items.forEach(item => {
      item.addEventListener('mouseenter', () => {
        if (hover.matches) { close(item); item.open = true; }
      });
      item.addEventListener('mouseleave', () => {
        if (hover.matches && !item.contains(document.activeElement)) item.open = false;
      });
      item.addEventListener('toggle', event => {
        if (event.target === item && item.open) close(item);
      });
      item.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
          event.stopPropagation(); item.open = false;
          item.querySelector('summary').focus();
        }
      });
      item.addEventListener('focusout', event => {
        if (event.relatedTarget && !item.contains(event.relatedTarget)) item.open = false;
      });
    });
    button?.addEventListener('click', () => {
      const open = button.getAttribute('aria-expanded') !== 'true';
      button.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('mm-open', open);
    });
  }
  document.addEventListener('click', event => {
    if (!event.target.closest('.mm-nav-wrap')) {
      document.querySelectorAll('.mm-nav .mm-dropdown').forEach(item => item.open = false);
      document.querySelector('.mm-nav')?.classList.remove('mm-open');
      document.querySelector('.mm-menu-toggle')?.setAttribute('aria-expanded', 'false');
    }
  });
  bind();
  const content = document.querySelector('#site-content');
  if (content) new MutationObserver(bind).observe(content, {childList:true});
})();
