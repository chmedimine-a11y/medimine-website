(() => {
  const selector = '.medimine-header-toggle';
  const smallScreen = matchMedia('(max-width: 820px)');

  function initialize() {
    document.querySelectorAll(selector).forEach(button => { button.hidden = false; });
  }

  function close(button, restoreFocus = false) {
    button.setAttribute('aria-expanded', 'false');
    if (restoreFocus) button.focus();
  }

  document.addEventListener('click', event => {
    const button = event.target.closest(selector);
    if (button) {
      button.setAttribute('aria-expanded', String(button.getAttribute('aria-expanded') === 'false'));
      return;
    }
    const openButton = document.querySelector(`${selector}[aria-expanded="true"]`);
    if (openButton && (!event.target.closest('.medimine-header') || event.target.closest('a'))) close(openButton);
  });

  document.addEventListener('keydown', event => {
    const button = event.target.closest('.medimine-header')?.querySelector(selector);
    if (event.key === 'Escape' && button?.getAttribute('aria-expanded') === 'true') close(button, true);
  });

  smallScreen.addEventListener('change', () => document.querySelectorAll(selector).forEach(button => close(button)));
  initialize();
  const translatedContent = document.getElementById('site-content');
  if (translatedContent) new MutationObserver(initialize).observe(translatedContent, { childList: true });
})();
