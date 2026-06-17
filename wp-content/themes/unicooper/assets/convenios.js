(function () {
  'use strict';

  const list = document.getElementById('uc-convenios-list');
  const searchEl = document.getElementById('uc-search');
  const cityEl = document.getElementById('uc-city');
  const instrEl = document.getElementById('uc-instrumentation');
  const auditEl = document.getElementById('uc-audit');

  if (!list) return;

  let debounce;

  function normalize(s) {
    return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
  }

  function agreementLocations(item) {
    return String(item.city || '').split(/,|\se\s|\/|;/i).map(s => s.trim()).filter(Boolean);
  }

  function renderCard(item) {
    const IC_PIN    = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';
    const IC_PEOPLE = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
    const IC_TOOL   = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>';
    const IC_CLIP   = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>';
    const IC_INFO   = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';
    const IC_EXT    = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>';

    const esc = s => String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

    const c = normalize(item.category || '');
    let icon;
    if (c.includes('consultorio')) icon = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>';
    else if (c.includes('faturamento')) icon = IC_CLIP;
    else if (c.includes('procedimento')) icon = IC_TOOL;
    else icon = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>';

    const img = item.imageUrl && /^https?:/.test(item.imageUrl)
      ? `<figure class="agreement-thumb"><img src="${esc(item.imageUrl)}" alt="${esc(item.name)}" loading="lazy"></figure>`
      : '<div class="agreement-thumb agreement-thumb--placeholder" aria-hidden="true"></div>';

    const rules = item.rules ? `<div class="agreement-alert">${IC_INFO}<span>${esc(item.rules)}</span></div>` : '';
    const link  = item.link  ? `<div class="actions"><a class="button primary partner-button" href="${esc(item.link)}" target="_blank" rel="noopener">Acessar parceiro${IC_EXT}</a></div>` : '';

    return `
<article class="agreement-card">
  <span class="tag">${icon}${esc(item.category || 'Convênio')}</span>
  <div class="agreement-header">${img}
    <div class="agreement-title">
      <h3>${esc(item.name)}</h3>
      <p>${esc(item.description)}</p>
    </div>
  </div>
  <div class="meta-list">
    ${item.city ? `<span class="meta-chip">${IC_PIN}${esc(item.city)}</span>` : ''}
    ${item.unit ? `<span class="meta-chip">${IC_PEOPLE}${esc(item.unit)}</span>` : ''}
    <span class="meta-chip">${IC_TOOL}Instrumentação: ${item.allowsInstrumentation ? 'Sim' : 'Não'}</span>
    <span class="meta-chip">${IC_CLIP}Auditoria in loco: ${item.requiresOnsiteAudit ? 'Sim' : 'Não'}</span>
  </div>
  ${rules}${link}
</article>`;
  }

  function applyFilters() {
    const search = normalize(searchEl ? searchEl.value : '');
    const city   = cityEl   ? cityEl.value   : 'Todos';
    const instr  = instrEl  ? instrEl.value  : 'Todos';
    const audit  = auditEl  ? auditEl.value  : 'Todos';

    const items = (window.UC_CONVENIOS || []).filter(item => {
      if (search) {
        const text = normalize([item.name, item.section, item.category, item.city, item.unit, item.description, item.rules].filter(Boolean).join(' '));
        if (!text.includes(search)) return false;
      }
      if (city !== 'Todos') {
        const locs = agreementLocations(item).map(normalize);
        if (!locs.includes(normalize(city))) return false;
      }
      if (instr !== 'Todos' && (instr === 'Sim') !== Boolean(item.allowsInstrumentation)) return false;
      if (audit !== 'Todos' && (audit === 'Sim') !== Boolean(item.requiresOnsiteAudit)) return false;
      return true;
    });

    if (!items.length) {
      list.innerHTML = '<p class="empty">Nenhum convênio encontrado com esses filtros.</p>';
    } else {
      list.innerHTML = items.map(renderCard).join('');
    }
  }

  function onInput() {
    clearTimeout(debounce);
    debounce = setTimeout(applyFilters, 200);
  }

  if (searchEl) searchEl.addEventListener('input', onInput);
  if (cityEl)   cityEl.addEventListener('change', applyFilters);
  if (instrEl)  instrEl.addEventListener('change', applyFilters);
  if (auditEl)  auditEl.addEventListener('change', applyFilters);
})();
