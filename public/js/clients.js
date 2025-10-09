(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const pageSizeEl = document.getElementById('clients-page-size');
  const searchEl = document.getElementById('clients-search');
  const prevBtn = document.getElementById('clients-prev');
  const nextBtn = document.getElementById('clients-next');
  const pageNumEl = document.getElementById('clients-page-num');
  const infoEl = document.getElementById('tbl-clients-info');
  const tbody = document.getElementById('tbl-clients-body');

  const openBtn = document.querySelector('[data-open-modal="#modal-client"]');
  const modal = document.getElementById('modal-client');
  const form = document.getElementById('form-client');
  const saveBtn = document.getElementById('btn-validate-client');
  const mapEl = document.getElementById('client-map');

  const routes = {
    list: '/colaboradores/clientes/data',
    store: '/colaboradores/clientes',
    update: id => `/colaboradores/clientes/${id}`,
    destroy: id => `/colaboradores/clientes/${id}`,
    departs: '/ubicacion/departamentos',
    provs: '/ubicacion/provincias',
    dists: '/ubicacion/distritos'
  };

  let state = { page: 1, pageSize: parseInt(pageSizeEl?.value || '10', 10), search: '', tipo: 'Cliente' };
  let editingId = null;
  let gmap = null, gmarker = null;
  let lmap = null, lmarker = null; // Leaflet fallback

  function loadGmaps(){
    return new Promise((resolve) => {
      if (window.google && window.google.maps) return resolve('google');
      const key = window.GMAPS_KEY;
      if (!key) return resolve('leaflet'); // sin key, usaremos Leaflet
      const cb = 'initGMap_'+Date.now();
      window[cb] = () => resolve('google');
      const s = document.createElement('script');
      s.src = `https://maps.googleapis.com/maps/api/js?key=${key}&callback=${cb}`;
      s.async = true; s.defer = true; s.onerror = () => resolve('leaflet');
      document.head.appendChild(s);
    });
  }

  function loadLeaflet(){
    return new Promise((resolve) => {
      if (window.L && typeof window.L.map === 'function') return resolve();
      const link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
      document.head.appendChild(link);
      const s = document.createElement('script');
      s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
      s.async = true; s.defer = true; s.onload = () => resolve(); s.onerror = () => resolve();
      document.head.appendChild(s);
    });
  }

  function ensureMap(){
    if (!mapEl || !(window.google && window.google.maps)) return;
    if (gmap) return;
    // Default light theme map (sin estilos oscuros)
    gmap = new google.maps.Map(mapEl, { center:{lat:-12.0464,lng:-77.0428}, zoom:12, mapTypeControl:false, streetViewControl:false, fullscreenControl:false });
    gmarker = new google.maps.Marker({ map: gmap, draggable:false });
    gmap.addListener('click', (e)=> {
      setLatLng(e.latLng.lat(), e.latLng.lng());
    });
  }

  function setLatLng(lat, lng){
    const pos = {lat: Number(lat), lng: Number(lng)};
    if (gmap && gmarker){
      gmarker.setPosition(pos);
      gmap.setCenter(pos);
    }
    if (lmap){
      if (!lmarker) lmarker = L.marker([pos.lat, pos.lng]).addTo(lmap); else lmarker.setLatLng([pos.lat, pos.lng]);
      lmap.setView([pos.lat, pos.lng], lmap.getZoom() || 12);
    }
    document.getElementById('cl_ub').value = `${pos.lat.toFixed(6)},${pos.lng.toFixed(6)}`;
  }

  function parseUbicacion(val){
    const m = (val||'').split(',').map(v=>parseFloat(v.trim()));
    if (m.length===2 && Number.isFinite(m[0]) && Number.isFinite(m[1])) return {lat:m[0], lng:m[1]};
    return null;
  }

  function setPager(total){
    const last = Math.max(1, Math.ceil(total / state.pageSize));
    pageNumEl.textContent = state.page;
    prevBtn.disabled = state.page <= 1;
    nextBtn.disabled = state.page >= last;
    const from = total === 0 ? 0 : ((state.page-1)*state.pageSize + 1);
    const to = Math.min(state.page*state.pageSize, total);
    infoEl.textContent = `Showing ${from} to ${to} of ${total} entries`;
  }

  function rowActions(item){
    const wrap = document.createElement('div');
    wrap.style.display='flex';
    wrap.style.gap='6px';
    const edit = document.createElement('button');
    edit.className = 'btn btn-primary';
    edit.textContent = 'Editar';
    edit.addEventListener('click', ()=> openModal(item));
    const del = document.createElement('button');
    del.className = 'btn btn-danger';
    del.textContent = 'Eliminar';
    del.addEventListener('click', ()=> destroy(item.id));
    wrap.append(edit, del);
    return wrap;
  }

  async function fetchList(){
    const url = new URL(routes.list, window.location.origin);
    url.searchParams.set('page', state.page);
    url.searchParams.set('pageSize', state.pageSize);
    url.searchParams.set('search', state.search);
    url.searchParams.set('tipo', state.tipo);
    const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
    const data = await res.json();
    renderTable(data.items || []);
    setPager(data.total || 0);
  }

  function renderTable(items){
    tbody.innerHTML = '';
    if (!items.length){
      const tr = document.createElement('tr');
      tr.className='empty';
      const td = document.createElement('td');
      td.colSpan = 8;
      td.textContent = 'No data available in table';
      tr.appendChild(td);
      tbody.appendChild(tr);
      return;
    }
    for (const it of items){
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${(it.nombre||'') + (it.apellido?(' '+it.apellido):'')}</td>
        <td>${it.dni ?? ''}</td>
        <td>${it.telefono1 ?? ''}</td>
        <td>${it.telefono2 ?? ''}</td>
        <td>${it.email ?? ''}</td>
        <td>${it.sbs ?? ''}</td>
        <td>${it.estado ?? ''}</td>
        <td></td>
      `;
      tr.lastElementChild.appendChild(rowActions(it));
      tbody.appendChild(tr);
    }
  }

  async function loadUbigeo(){
    const depSel = document.getElementById('cl_depa');
    const provSel = document.getElementById('cl_prov');
    const distSel = document.getElementById('cl_dist');
    depSel.innerHTML = '<option value="">Elegir</option>';
    provSel.innerHTML = '<option value="">Elegir</option>';
    distSel.innerHTML = '<option value="">Elegir</option>';
    // Departamentos
    const res = await fetch(routes.departs, { headers: { 'Accept':'application/json' }});
    if (res.ok){
      const list = await res.json();
      for (const d of list){
        const opt = document.createElement('option'); opt.value=d.id; opt.textContent=d.nombre; depSel.appendChild(opt);
      }
    }
    depSel.onchange = async () => {
      provSel.innerHTML = '<option value="">Elegir</option>';
      distSel.innerHTML = '<option value="">Elegir</option>';
      if (!depSel.value) return;
      const r = await fetch(`${routes.provs}?department_id=${depSel.value}`, { headers: { 'Accept':'application/json' }});
      if (r.ok){
        const list = await r.json();
        for (const p of list){ const opt=document.createElement('option'); opt.value=p.id; opt.textContent=p.nombre; provSel.appendChild(opt); }
      }
    };
    provSel.onchange = async () => {
      distSel.innerHTML = '<option value="">Elegir</option>';
      if (!provSel.value) return;
      const r = await fetch(`${routes.dists}?province_id=${provSel.value}`, { headers: { 'Accept':'application/json' }});
      if (r.ok){
        const list = await r.json();
        for (const d of list){ const opt=document.createElement('option'); opt.value=d.id; opt.textContent=d.nombre; distSel.appendChild(opt); }
      }
    };
  }

  function openModal(item){
    form.reset();
    editingId = null;
    [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
    if (item){
      editingId = item.id;
      document.getElementById('cl_nombre').value = item.nombre || '';
      document.getElementById('cl_apellido').value = item.apellido || '';
      document.getElementById('cl_dni').value = item.dni || '';
      document.getElementById('cl_ruc').value = item.ruc || '';
      document.getElementById('cl_tel1').value = item.telefono1 || '';
      document.getElementById('cl_tel2').value = item.telefono2 || '';
      document.getElementById('cl_email').value = item.email || '';
      document.getElementById('cl_sexo').value = item.sexo || '';
      document.getElementById('cl_sbs').value = item.sbs || '';
      document.getElementById('cl_estado').value = item.estado || 'Activo';
      document.getElementById('cl_dir').value = item.direccion || '';
      document.getElementById('cl_ref').value = item.referencia || '';
      document.getElementById('cl_ub').value = item.ubicacion || '';
    }
    modal.classList.add('open');
    // inicializar mapa al abrir modal
    loadGmaps().then(async (which) => {
      if (which === 'google') {
        ensureMap();
        if (gmap){
          const ub = parseUbicacion(document.getElementById('cl_ub').value);
          if (ub) setLatLng(ub.lat, ub.lng);
          setTimeout(()=> { if (window.google && google.maps) google.maps.event.trigger(gmap,'resize'); }, 150);
        }
      } else {
        await loadLeaflet();
        if (mapEl && window.L){
          if (!lmap){
            lmap = L.map(mapEl, { center: [-12.0464, -77.0428], zoom: 12, zoomControl: true });
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
              attribution: '&copy; OpenStreetMap &copy; CARTO',
              subdomains: 'abcd', maxZoom: 19
            }).addTo(lmap);
            lmap.on('click', (e)=> setLatLng(e.latlng.lat, e.latlng.lng));
          }
          const ub = parseUbicacion(document.getElementById('cl_ub').value) || {lat:-12.0464,lng:-77.0428};
          setLatLng(ub.lat, ub.lng);
          setTimeout(()=> { if (lmap) lmap.invalidateSize(); }, 150);
        }
      }
    });
  }
  function closeModal(){ modal.classList.remove('open'); }

  async function save(){
    const payload = {
      tipo: state.tipo,
      nombre: document.getElementById('cl_nombre').value.trim(),
      apellido: document.getElementById('cl_apellido').value.trim(),
      dni: document.getElementById('cl_dni').value.trim(),
      ruc: document.getElementById('cl_ruc').value.trim(),
      departamento: document.getElementById('cl_depa').value,
      provincia: document.getElementById('cl_prov').value,
      distrito: document.getElementById('cl_dist').value,
      conyuge: document.getElementById('cl_cony').value.trim(),
      telefono1: document.getElementById('cl_tel1').value.trim(),
      telefono2: document.getElementById('cl_tel2').value.trim(),
      email: document.getElementById('cl_email').value.trim(),
      sexo: document.getElementById('cl_sexo').value,
      sbs: document.getElementById('cl_sbs').value,
      direccion: document.getElementById('cl_dir').value.trim(),
      referencia: document.getElementById('cl_ref').value.trim(),
      ubicacion: document.getElementById('cl_ub').value.trim(),
      estado: document.getElementById('cl_estado').value,
    };
    [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
    const url = editingId ? routes.update(editingId) : routes.store;
    const method = editingId ? 'PUT' : 'POST';
    const res = await fetch(url, { method, headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }, body: JSON.stringify(payload) });
    if (res.status === 422){
      const e = await res.json();
      const errs = e.errors || {};
      for (const k in errs){
        const el = form.querySelector(`[data-error-for="${k}"]`);
        if (el) el.textContent = errs[k][0] || 'Campo inválido';
      }
      return;
    }
    if (!res.ok){ alert('Ocurrió un error'); return; }
    closeModal();
    await fetchList();
  }

  async function destroy(id){
    if (!confirm('¿Eliminar este cliente?')) return;
    const res = await fetch(routes.destroy(id), { method:'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }});
    if (!res.ok){ alert('No se pudo eliminar'); return; }
    await fetchList();
  }

  // Events
  pageSizeEl.addEventListener('change', ()=> { state.pageSize = parseInt(pageSizeEl.value,10); state.page = 1; fetchList(); });
  searchEl.addEventListener('input', ()=> { state.search = searchEl.value; state.page = 1; fetchList(); });
  prevBtn.addEventListener('click', ()=> { if (state.page>1){ state.page--; fetchList(); }});
  nextBtn.addEventListener('click', ()=> { state.page++; fetchList(); });
  if (openBtn) openBtn.addEventListener('click', async ()=> { await loadUbigeo(); openModal(null); });
  document.body.addEventListener('click', function(ev){ if (ev.target.matches('[data-close-modal]')) closeModal(); });
  document.addEventListener('keydown', e=> { if (e.key==='Escape') closeModal(); });
  saveBtn.addEventListener('click', save);

  // Init
  fetchList();
})();
