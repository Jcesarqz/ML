(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  const pageSizeEl = document.getElementById('users-page-size');
  const searchEl = document.getElementById('users-search');
  const prevBtn = document.getElementById('users-prev');
  const nextBtn = document.getElementById('users-next');
  const pageNumEl = document.getElementById('users-page-num');
  const infoEl = document.getElementById('tbl-users-info');
  const tbody = document.getElementById('tbl-users-body');

  const openBtn = document.querySelector('[data-open-modal="#modal-user"]');
  const modal = document.getElementById('modal-user');
  const form = document.getElementById('form-user');
  const saveBtn = document.getElementById('btn-validate-user');

  const routes = {
    list: '/colaboradores/usuarios/data',
    store: '/colaboradores/usuarios',
    update: id => `/colaboradores/usuarios/${id}`,
    destroy: id => `/colaboradores/usuarios/${id}`,
    agencyOptions: '/agencias/agencias/options'
  };

  let state = { page: 1, pageSize: parseInt(pageSizeEl?.value || '10', 10), search: '' };
  let editingId = null;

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
        <td>${it.usuario ?? ''}</td>
        <td>${it.agencia ?? ''}</td>
        <td>${it.cargo ?? ''}</td>
        <td>${it.dni ?? ''}</td>
        <td>${it.telefono ?? ''}</td>
        <td>${it.email ?? ''}</td>
        <td>${it.estado ?? ''}</td>
        <td></td>
      `;
      tr.lastElementChild.appendChild(rowActions(it));
      tbody.appendChild(tr);
    }
  }

  async function loadAgencies(){
    const sel = document.getElementById('us_agencia');
    if (!sel) return;
    sel.innerHTML = '<option value="">Seleccionar</option>';
    const res = await fetch(routes.agencyOptions, { headers: { 'Accept':'application/json' }});
    if (!res.ok) return;
    const list = await res.json();
    for (const it of list){
      const opt = document.createElement('option');
      opt.value = it.agencia;
      opt.textContent = it.agencia;
      sel.appendChild(opt);
    }
  }

  function openModal(item){
    // reset
    form.reset();
    editingId = null;
    [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
    if (item){
      editingId = item.id;
      document.getElementById('us_cargo').value = item.cargo || '';
      document.getElementById('us_nombre').value = item.nombre || '';
      document.getElementById('us_apellido').value = item.apellido || '';
      document.getElementById('us_dni').value = item.dni || '';
      document.getElementById('us_ruc').value = item.ruc || '';
      document.getElementById('us_tel').value = item.telefono || '';
      document.getElementById('us_email').value = item.email || '';
      document.getElementById('us_sexo').value = item.sexo || '';
      document.getElementById('us_dir').value = item.direccion || '';
      document.getElementById('us_ref').value = item.referencia || '';
      document.getElementById('us_agencia').value = item.agencia || '';
      document.getElementById('us_estado').value = item.estado || 'Activo';
    }
    modal.classList.add('open');
  }
  function closeModal(){ modal.classList.remove('open'); }

  function collectFormData(){
    const fd = new FormData();
    fd.append('cargo', document.getElementById('us_cargo').value);
    fd.append('nombre', document.getElementById('us_nombre').value.trim());
    fd.append('apellido', document.getElementById('us_apellido').value.trim());
    fd.append('dni', document.getElementById('us_dni').value.trim());
    fd.append('ruc', document.getElementById('us_ruc').value.trim());
    fd.append('telefono', document.getElementById('us_tel').value.trim());
    fd.append('email', document.getElementById('us_email').value.trim());
    fd.append('sexo', document.getElementById('us_sexo').value);
    fd.append('direccion', document.getElementById('us_dir').value.trim());
    fd.append('referencia', document.getElementById('us_ref').value.trim());
    fd.append('agencia', document.getElementById('us_agencia').value);
    fd.append('estado', document.getElementById('us_estado').value);
    const file = document.getElementById('us_perfil').files[0];
    if (file) fd.append('perfil', file);
    return fd;
  }

  async function save(){
    const fd = collectFormData();
    const isUpdate = !!editingId;
    if (isUpdate) fd.append('_method', 'PUT');
    const url = isUpdate ? routes.update(editingId) : routes.store;
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' },
      body: fd
    });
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
    if (!confirm('¿Eliminar este usuario?')) return;
    const res = await fetch(routes.destroy(id), { method:'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }});
    if (!res.ok){ alert('No se pudo eliminar'); return; }
    await fetchList();
  }

  // Events
  pageSizeEl.addEventListener('change', ()=> { state.pageSize = parseInt(pageSizeEl.value,10); state.page = 1; fetchList(); });
  searchEl.addEventListener('input', ()=> { state.search = searchEl.value; state.page = 1; fetchList(); });
  prevBtn.addEventListener('click', ()=> { if (state.page>1){ state.page--; fetchList(); }});
  nextBtn.addEventListener('click', ()=> { state.page++; fetchList(); });
  if (openBtn) openBtn.addEventListener('click', async ()=> { await loadAgencies(); openModal(null); });
  document.body.addEventListener('click', function(ev){ if (ev.target.matches('[data-close-modal]')) closeModal(); });
  document.addEventListener('keydown', e=> { if (e.key==='Escape') closeModal(); });
  saveBtn.addEventListener('click', save);

  // Init
  fetchList();
})();

