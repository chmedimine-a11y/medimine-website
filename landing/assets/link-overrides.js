(() => {
  const links = window.MEDIMINE_LANDING_LINKS || {};
  document.querySelectorAll('a[href]').forEach(anchor => {
    const original = anchor.getAttribute('href');
    const hashAt = original.indexOf('#');
    const path = hashAt < 0 ? original : original.slice(0, hashAt);
    const hash = hashAt < 0 ? '' : original.slice(hashAt);
    if (Object.prototype.hasOwnProperty.call(links, original)) {
      anchor.setAttribute('href', links[original]);
    } else if (Object.prototype.hasOwnProperty.call(links, path)) {
      const target = links[path];
      anchor.setAttribute('href', target + (target.includes('#') ? '' : hash));
    }
  });
})();
