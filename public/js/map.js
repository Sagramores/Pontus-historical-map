(() => {
  const I = window.PONTOS_I18N, $ = (id) => document.getElementById(id);
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const state = { types: new Set(), meta: null };
  let map, layer, timer;

  const params = () => {
    const p = new URLSearchParams();
    state.types.forEach((t) => p.append('type[]', t));
    ['q', 'subtype', 'region', 'year_from', 'year_to', 'source', 'researcher', 'license'].forEach((k) => $(k).value && p.set(k, $(k).value));
    return p;
  };

  const fill = (id, items, val = (x) => x.id, lab = (x) => x.label) =>
    items.forEach((x) => $(id).insertAdjacentHTML('beforeend', `<option value="${esc(val(x))}">${esc(lab(x))}</option>`));

  function icon(f) {
    const p = f.properties;
    return L.divIcon({ className: '', html: `<div class="pin" style="background:${p.color}">${p.icon}</div>`, iconSize: [30, 30], iconAnchor: [15, 15] });
  }

  async function load() {
    const res = await fetch('/api/v1/records?' + params(), { headers: { Accept: 'application/json' } });
    const data = await res.json();
    layer.clearLayers();
    const pts = [];
    data.features.forEach((f) => {
      if (!f.geometry) return;
      const [lng, lat] = f.geometry.coordinates;
      L.marker([lat, lng], { icon: icon(f), title: f.properties.title }).on('click', () => openDetail(f.properties.id)).addTo(layer);
      pts.push([lat, lng]);
    });
    if (pts.length) map.fitBounds(pts, { padding: [40, 40], maxZoom: 9 });
    $('count').textContent = `(${data.features.length} ${I.results})`;
    $('results').innerHTML = data.features.length ? data.features.map((f) => {
      const p = f.properties;
      return `<a data-id="${esc(p.id)}">${p.icon} <strong>${esc(p.title)}</strong> <span class="muted">${esc(p.region || '')}${f.geometry ? '' : ' · ' + I.no_location}</span></a>`;
    }).join('') : `<p class="muted">${I.none}</p>`;
    $('results').querySelectorAll('a').forEach((a) => a.addEventListener('click', () => openDetail(a.dataset.id)));
  }

  async function openDetail(id) {
    const d = await (await fetch('/api/v1/records/' + id)).json();
    const det = Object.entries(d.details || {}).map(([k, v]) => `<tr><th>${esc(k)}</th><td>${esc(v)}</td></tr>`).join('');
    $('detail').innerHTML = `
      <p class="muted">${d.icon} ${esc(d.type_label)}${d.subtype_label ? ' · ' + esc(d.subtype_label) : ''}</p>
      <h2>${esc(d.title)}</h2>
      <p class="muted">${esc([d.place_name, d.region, d.era].filter(Boolean).join(' · '))}</p>
      <p>${esc(d.summary || '')}</p>
      ${d.description ? `<p>${esc(d.description).replace(/\n/g, '<br>')}</p>` : ''}
      ${det ? `<table>${det}</table>` : ''}
      <div class="rights"><strong>${I.source_rights}</strong><br>
        ${I.source}: ${esc(d.source.label)}${d.source.locator ? ', ' + esc(d.source.locator) : ''}${d.source.url ? ` (<a href="${esc(d.source.url)}" target="_blank" rel="noopener">link</a>)` : ''}<br>
        ${I.researcher}: ${esc(d.credit)}<br>
        ${I.license}: ${d.license.url ? `<a href="${esc(d.license.url)}" target="_blank" rel="noopener">${esc(d.license.name)}</a>` : esc(d.license.name)}<br>
        ${I.registered}: ${esc(d.registered_at)}
      </div>
      <p><strong>${I.citation}</strong></p>
      <div class="cite" id="cite">${esc(d.citation)}</div>
      <p><button class="btn sec" id="copy">${I.copy}</button> <a class="btn sec" href="${esc(d.permalink)}">${I.permalink}</a></p>`;
    $('copy').onclick = () => navigator.clipboard?.writeText(d.citation);
    $('panel').classList.add('open');
    if (d.lat != null) map.panTo([d.lat, d.lng]);
    if (innerWidth < 800) $('filters').open = false;
  }

  const refresh = () => { clearTimeout(timer); timer = setTimeout(load, 250); };

  async function init() {
    const m = state.meta = await (await fetch('/api/v1/meta')).json();
    map = L.map('map').setView(m.map.center, m.map.zoom);
    L.tileLayer(m.map.tiles.url, { attribution: m.map.tiles.attribution, maxZoom: 18 }).addTo(map);
    layer = L.layerGroup().addTo(map);
    m.types.forEach((t) => {
      const c = document.createElement('span');
      c.className = 'chip'; c.textContent = `${t.icon} ${t.label}`;
      c.onclick = () => { state.types.has(t.key) ? state.types.delete(t.key) : state.types.add(t.key); c.classList.toggle('on'); syncSubtypes(); refresh(); };
      $('types').appendChild(c);
    });
    fill('region', m.regions); fill('license', m.licenses); fill('source', m.sources);
    fill('researcher', m.researchers, (x) => x, (x) => x);
    ['q', 'subtype', 'region', 'year_from', 'year_to', 'source', 'researcher', 'license'].forEach((k) => $(k).addEventListener('input', refresh));
    $('reset').onclick = () => { state.types.clear(); document.querySelectorAll('.chip.on').forEach((c) => c.classList.remove('on'));
      ['q', 'subtype', 'region', 'year_from', 'year_to', 'source', 'researcher', 'license'].forEach((k) => ($(k).value = '')); syncSubtypes(); load(); };
    $('close').onclick = () => $('panel').classList.remove('open');
    if (innerWidth < 800) $('filters').open = false;
    load();
  }

  function syncSubtypes() {
    const sel = $('subtype'); sel.innerHTML = '<option value="">—</option>';
    const types = state.types.size ? state.meta.types.filter((t) => state.types.has(t.key)) : state.meta.types;
    const seen = new Set();
    types.forEach((t) => t.subtypes.forEach((s) => { if (!seen.has(s.key)) { seen.add(s.key); sel.insertAdjacentHTML('beforeend', `<option value="${esc(s.key)}">${esc(s.label)}</option>`); } }));
  }

  init().then(syncSubtypes);
})();
