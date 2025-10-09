<?php $__env->startSection('title','Aportes'); ?>
<?php $__env->startSection('content'); ?>
<div class="cards single">
  <div class="card">
    <div class="card-header">Registro de Aportes</div>
    <div class="card-body">
      <div class="table-toolbar">
        <div class="left">
          <label>Show
            <select class="tbl-page-size" id="aporte-page-size">
              <option>10</option>
              <option>25</option>
              <option>50</option>
            </select>
            entries
          </label>
        </div>
        <div class="right">
          <label>Search:
            <input type="text" class="tbl-search" id="aporte-search" placeholder="">
          </label>
          <button class="btn btn-success" data-open-modal="#modal-aporte">+ Agregar</button>
        </div>
      </div>

      <div class="table-wrap">
        <table class="table" id="tbl-aportes">
          <thead>
            <tr>
              <th>Usuario</th>
              <th>Aporte</th>
              <th>Monto</th>
              <th>Condición</th>
              <th>Fecha</th>
              <th style="width:160px">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbl-aportes-body">
            <tr class="empty">
              <td colspan="6">No data available in table</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td>Total</td>
              <td></td>
              <td><strong id="tbl-aportes-total">S/ 0.00</strong></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div class="table-footer">
        <div class="info" id="tbl-aportes-info">Showing 0 to 0 of 0 entries</div>
        <div class="pager">
          <button class="btn btn-light" id="aporte-prev" disabled>Previous</button>
          <span id="aporte-page-num" class="page-num">1</span>
          <button class="btn btn-light" id="aporte-next" disabled>Next</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<div class="modal" id="modal-aporte" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="document">
    <div class="modal-header">
      <div class="modal-title">Nuevo registro</div>
      <button type="button" class="modal-close" aria-label="Cerrar" data-close-modal>&times;</button>
    </div>
    <div class="modal-body">
      <form id="form-aporte" action="#" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <input type="hidden" id="aporte-id" value="">
        <div class="form-grid" style="grid-template-columns:1fr 1fr;">
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="motivo">Motivo</label>
            <input type="text" id="motivo" name="motivo" placeholder="" />
            <small class="error" data-error-for="motivo"></small>
          </div>

          <div class="form-group">
            <label for="usuario">Usuario</label>
            <select id="usuario" name="usuario">
              <option value="">Seleccionar</option>
              <option value="admin">admin</option>
              <option value="anonimo">anónimo</option>
            </select>
            <small class="error" data-error-for="usuario"></small>
          </div>

          <div class="form-group">
            <label for="monto">Monto</label>
            <input type="number" id="monto" name="monto" step="0.01" placeholder="0.00" />
            <small class="error" data-error-for="monto"></small>
          </div>

          <div class="form-group" style="grid-column:1 / -1;">
            <label for="condicion">Condición</label>
            <input type="text" id="condicion" name="condicion" placeholder="" />
            <small class="error" data-error-for="condicion"></small>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-light" type="button" data-close-modal>Cerrar</button>
      <button class="btn btn-success" type="button" id="btn-save-aporte">Guardar</button>
    </div>
  </div>
</div>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  (function(){
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const pageSizeEl = document.getElementById('aporte-page-size');
    const searchEl = document.getElementById('aporte-search');
    const prevBtn = document.getElementById('aporte-prev');
    const nextBtn = document.getElementById('aporte-next');
    const pageNumEl = document.getElementById('aporte-page-num');
    const infoEl = document.getElementById('tbl-aportes-info');
    const tbody = document.getElementById('tbl-aportes-body');
    const totalEl = document.getElementById('tbl-aportes-total');

    const openBtn = document.querySelector('[data-open-modal="#modal-aporte"]');
    const modal = document.getElementById('modal-aporte');
    const form = document.getElementById('form-aporte');
    const saveBtn = document.getElementById('btn-save-aporte');
    const idEl = document.getElementById('aporte-id');

    let state = { page: 1, pageSize: parseInt(pageSizeEl.value,10), search: '' };

    function currency(n){
      const v = Number(n||0);
      return 'S/ ' + v.toLocaleString('es-PE', {minimumFractionDigits:2, maximumFractionDigits:2});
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

    function openModal(editItem){
      form.reset();
      [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
      if (editItem){
        idEl.value = editItem.id;
        form.motivo.value = editItem.motivo || '';
        form.usuario.value = editItem.usuario || '';
        form.monto.value = editItem.monto || '';
        form.condicion.value = editItem.condicion || '';
      } else {
        idEl.value = '';
      }
      modal.classList.add('open');
    }

    function closeModal(){ modal.classList.remove('open'); }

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
      const url = new URL("<?php echo e(route('agencies.aporte.data')); ?>", window.location.origin);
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
      let subtotal = 0;
      if (!items.length){
        const tr = document.createElement('tr');
        tr.className = 'empty';
        const td = document.createElement('td');
        td.colSpan = 6;
        td.textContent = 'No data available in table';
        tr.appendChild(td);
        tbody.appendChild(tr);
        totalEl.textContent = currency(0);
        return;
      }
      for (const it of items){
        subtotal += Number(it.monto||0);
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${it.usuario ?? ''}</td>
          <td>${it.motivo ?? ''}</td>
          <td>${currency(it.monto)}</td>
          <td>${it.condicion ?? ''}</td>
          <td>${it.fecha ?? ''}</td>
          <td></td>
        `;
        tr.lastElementChild.appendChild(rowActions(it));
        tbody.appendChild(tr);
      }
      totalEl.textContent = currency(subtotal);
    }

    async function save(){
      const id = idEl.value;
      const payload = {
        motivo: form.motivo.value.trim(),
        usuario: form.usuario.value,
        monto: form.monto.value,
        condicion: form.condicion.value.trim(),
      };
      [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
      const endpoint = id ? `<?php echo e(url('agencias/aporte')); ?>/${id}` : `<?php echo e(url('agencias/aporte')); ?>`;
      const method = id ? 'PUT' : 'POST';
      const res = await fetch(endpoint, { method, headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }, body: JSON.stringify(payload) });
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
      if (!confirm('¿Eliminar este aporte?')) return;
      const endpoint = `<?php echo e(url('agencias/aporte')); ?>/${id}`;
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
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ML\resources\views/agencies/aporte.blade.php ENDPATH**/ ?>