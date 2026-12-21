(() => {
  const fields = document.querySelector('[data-haoinvestor-location]');
  if (!fields) return;

  const region = fields.querySelector('select[name="region"]');
  const center = fields.querySelector('select[name="center"]');
  const notice = fields.querySelector('[role="status"]');
  const placeholder = center.options[0];
  const chooseCenter = placeholder.textContent;
  const groups = new Map(Array.from(center.querySelectorAll('optgroup'), group => [group.dataset.region, group]));
  const initialCenter = center.value;

  function updateCenters(previousCenter) {
    const group = groups.get(region.value);
    placeholder.textContent = region.value ? chooseCenter : center.dataset.chooseRegion;
    center.replaceChildren(placeholder);
    if (group) center.append(group.cloneNode(true));
    const available = Array.from(center.options).some(option => option.value === previousCenter);
    center.value = available ? previousCenter : '';
    notice.hidden = !region.value || Boolean(group);
  }

  region.addEventListener('change', () => updateCenters(''));
  updateCenters(initialCenter);
})();
