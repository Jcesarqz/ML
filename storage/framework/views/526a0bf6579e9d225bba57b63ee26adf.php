<?php $__env->startSection('title','Agencias'); ?>
<?php $__env->startSection('content'); ?>
<div class="cards single">
  <div class="card">
    <div class="card-header">Registro de Agencias</div>
    <div class="card-body">
      <div class="table-toolbar">
        <div class="left">
          <label>Show
            <select class="tbl-page-size" id="agencies-page-size">
              <option>10</option>
              <option>25</option>
              <option>50</option>
            </select>
            entries
          </label>
        </div>
        <div class="right">
          <label>Search:
            <input type="text" class="tbl-search" id="agencies-search" placeholder="">
          </label>
          <button class="btn btn-success" data-open-modal="#modal-agency">+ Agregar</button>
        </div>
      </div>

      <div class="table-wrap">
        <table class="table" id="tbl-agencies">
          <thead>
            <tr>
              <th>Agencia</th>
              <th>Responsable</th>
              <th>Telefono</th>
              <th>Email</th>
              <th>Capital</th>
              <th style="width:160px">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbl-agencies-body">
            <tr class="empty">
              <td colspan="6">No data available in table</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="table-footer">
        <div class="info" id="tbl-agencies-info">Showing 0 to 0 of 0 entries</div>
        <div class="pager">
          <button class="btn btn-light" id="agencies-prev" disabled>Previous</button>
          <span id="agencies-page-num" class="page-num">1</span>
          <button class="btn btn-light" id="agencies-next" disabled>Next</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<div class="modal" id="modal-agency" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="document">
    <div class="modal-header">
      <div class="modal-title" id="agency-modal-title">Nueva agencia</div>
      <button type="button" class="modal-close" aria-label="Cerrar" data-close-modal>&times;</button>
    </div>
    <div class="modal-body">
      <form id="form-agency" action="#" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <input type="hidden" id="agency-id" value="">
        <div class="form-grid" style="grid-template-columns:1fr 1fr;">
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="agencia">Agencia</label>
            <input type="text" id="agencia" name="agencia" />
            <small class="error" data-error-for="agencia"></small>
          </div>
          <div class="form-group">
            <label for="responsable">Responsable</label>
            <input type="text" id="responsable" name="responsable" />
            <small class="error" data-error-for="responsable"></small>
          </div>
          <div class="form-group">
            <label for="telefono">Telefono</label>
            <input type="text" id="telefono" name="telefono" />
            <small class="error" data-error-for="telefono"></small>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" />
            <small class="error" data-error-for="email"></small>
          </div>
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="direccion">Direccion</label>
            <textarea id="direccion" name="direccion" rows="2"></textarea>
            <small class="error" data-error-for="direccion"></small>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-light" type="button" data-close-modal>Cerrar</button>
      <button class="btn btn-success" type="button" id="btn-save-agency">Guardar</button>
    </div>
  </div>
</div>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  (function(){
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const pageSizeEl = document.getElementById('agencies-page-size');
    const searchEl = document.getElementById('agencies-search');
    const prevBtn = document.getElementById('agencies-prev');
    const nextBtn = document.getElementById('agencies-next');
    const pageNumEl = document.getElementById('agencies-page-num');
    const infoEl = document.getElementById('tbl-agencies-info');
    const tbody = document.getElementById('tbl-agencies-body');
    const openBtn = document.querySelector('[data-open-modal="#modal-agency"]');
    const modal = document.getElementById('modal-agency');
    const form = document.getElementById('form-agency');
    const saveBtn = document.getElementById('btn-save-agency');
    const modalTitle = document.getElementById('agency-modal-title');
    const idEl = document.getElementById('agency-id');

    let state = { page: 1, pageSize: parseInt(pageSizeEl.value,10), search: '' };

    function currency(n){
      const v = Number(n||0);
      return 'S/ ' + v.toLocaleString('es-PE', {minimumFractionDigits:2, maximumFractionDigits:2});
    }

    function openModal(editItem){
      form.reset();
      [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
      if (editItem){
        modalTitle.textContent = 'Editar agencia';
        idEl.value = editItem.id;
        form.agencia.value = editItem.agencia;
        form.responsable.value = editItem.responsable || '';
        form.telefono.value = editItem.telefono || '';
        form.email.value = editItem.email || '';
        form.direccion.value = editItem.direccion || '';
      } else {
        modalTitle.textContent = 'Nueva agencia';
        idEl.value = '';
      }
      modal.classList.add('open');
    }

    function closeModal(){ modal.classList.remove('open'); }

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
      const url = new URL("<?php echo e(route('agencies.agency.data')); ?>", window.location.origin);
      url.searchParams.set('page', state.page);
      url.searchParams.set('pageSize', state.pageSize);
      url.searchParams.set('search', state.search);
      const res = await fetch(url, { headers: { 'Accept':'application/json' } });
      const data = await res.json();
      renderTable(data.items || []);
      setPager(data.total || 0);
    }

    function renderTable(items){
      tbody.innerHTML = '';
      if (!items.length){
        const tr = document.createElement('tr');
        tr.className = 'empty';
        const td = document.createElement('td');
        td.colSpan = 6;
        td.textContent = 'No data available in table';
        tr.appendChild(td);
        tbody.appendChild(tr);
        return;
      }
      for (const it of items){
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${it.agencia ?? ''}</td>
          <td>${it.responsable ?? ''}</td>
          <td>${it.telefono ?? ''}</td>
          <td>${it.email ?? ''}</td>
          <td>
            <button class="btn btn-indigo" type="button">Saldo ${currency(it.capital_saldo ?? it.capitals_sum_saldo)}</button>
          </td>
          <td></td>
        `;
        tr.lastElementChild.appendChild(rowActions(it));
        tbody.appendChild(tr);
      }
    }

    async function save(){
      const id = idEl.value;
      const payload = {
        agencia: form.agencia.value.trim(),
        responsable: form.responsable.value.trim(),
        telefono: form.telefono.value.trim(),
        email: form.email.value.trim(),
        direccion: form.direccion.value.trim(),
      };
      [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
      const endpoint = id ? `<?php echo e(url('agencias/agencias')); ?>/${id}` : `<?php echo e(url('agencias/agencias')); ?>`;
      const method = id ? 'PUT' : 'POST';
      const res = await fetch(endpoint, {
        method,
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' },
        body: JSON.stringify(payload)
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
      if (!confirm('¿Eliminar esta agencia?')) return;
      const endpoint = `<?php echo e(url('agencias/agencias')); ?>/${id}`;
      const res = await fetch(endpoint, { method:'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }});
      if (!res.ok){ alert('No se pudo eliminar'); return; }
      await fetchList();
    }

    // Events
    pageSizeEl.addEventListener('change', ()=> { state.pageSize = parseInt(pageSizeEl.value,10); state.page = 1; fetchList(); });
    searchEl.addEventListener('input', ()=> { state.search = searchEl.value; state.page = 1; fetchList(); });
    prevBtn.addEventListener('click', ()=> { if (state.page>1){ state.page--; fetchList(); }});
    nextBtn.addEventListener('click', ()=> { state.page++; fetchList(); });
    if (openBtn) openBtn.addEventListener('click', ()=> openModal(null));
    document.body.addEventListener('click', function(ev){ if (ev.target.matches('[data-close-modal]')) closeModal(); });
    document.addEventListener('keydown', e=> { if (e.key==='Escape') closeModal(); });
    saveBtn.addEventListener('click', save);

    // Init
    fetchList();
  })();
  // Fallback minimal modal open via data-open-modal + close via [data-close-modal]
  document.addEventListener('DOMContentLoaded', function(){
    const openBtn = document.querySelector('[data-open-modal="#modal-agency"]');
    const modal = document.getElementById('modal-agency');
    if (openBtn && modal) openBtn.addEventListener('click', ()=> modal.classList.add('open'));
    document.body.addEventListener('click', function(ev){ if (ev.target.matches('[data-close-modal]')) modal.classList.remove('open'); });
    document.addEventListener('keydown', function(e){ if (e.key==='Escape') modal.classList.remove('open'); });
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ML\resources\views/agencies/index.blade.php ENDPATH**/ ?>