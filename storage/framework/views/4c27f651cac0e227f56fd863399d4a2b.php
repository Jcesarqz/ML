
<?php $__env->startSection('title','Capital'); ?>
<?php $__env->startSection('content'); ?>
<div class="cards single">
  <div class="card">
    <div class="card-header">Lista de capital asignado</div>
    <div class="card-body">
      <div class="table-toolbar">
        <div class="left">
          <label>Show
            <select class="tbl-page-size" id="capital-page-size">
              <option>10</option>
              <option>25</option>
              <option>50</option>
            </select>
            entries
          </label>
        </div>
        <div class="right">
          <label>Search:
            <input type="text" class="tbl-search" id="capital-search" placeholder="">
          </label>
          <button class="btn btn-success" data-open-modal="#modal-capital">+ Agregar</button>
        </div>
      </div>

      <div class="table-wrap">
        <table class="table" id="tbl-capital">
          <thead>
            <tr>
              <th>Agencia</th>
              <th>Saldo</th>
              <th>Registrado por</th>
              <th>Fecha</th>
              <th style="width:160px">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbl-capital-body">
            <tr class="empty">
              <td colspan="5">No data available in table</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td>Saldo asignado</td>
              <td><strong id="tbl-capital-total">S/ 0.00</strong></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div class="table-footer">
        <div class="info" id="tbl-capital-info">Showing 0 to 0 of 0 entries</div>
        <div class="pager">
          <button class="btn btn-light" id="capital-prev" disabled>Previous</button>
          <span id="capital-page-num" class="page-num">1</span>
          <button class="btn btn-light" id="capital-next" disabled>Next</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<div class="modal" id="modal-capital" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="document">
    <div class="modal-header">
      <div class="modal-title">Nuevo registro</div>
      <button type="button" class="modal-close" aria-label="Cerrar" data-close-modal>&times;</button>
    </div>
    <div class="modal-body">
      <form id="form-capital" action="#" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <div class="available">Saldo disponible: <strong id="capital-available">S/ 0.00</strong></div>
        <div class="form-grid" style="grid-template-columns:1fr 1fr; margin-top:8px;">
          <div class="form-group">
            <label for="cap_agencia">Agencia</label>
            <select id="cap_agencia" name="agencia">
              <option value="">Seleccionar</option>
            </select>
            <small class="error" data-error-for="agencia"></small>
          </div>

          <div class="form-group">
            <label for="saldo">Monto</label>
            <input type="number" id="saldo" name="saldo" step="0.01" placeholder="0.00" />
            <small class="error" data-error-for="saldo"></small>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-light" type="button" data-close-modal>Cerrar</button>
      <button class="btn btn-success" type="button" id="btn-validate-capital">Validar registro</button>
    </div>
  </div>
</div>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  (function(){
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const pageSizeEl = document.getElementById('capital-page-size');
    const searchEl = document.getElementById('capital-search');
    const prevBtn = document.getElementById('capital-prev');
    const nextBtn = document.getElementById('capital-next');
    const pageNumEl = document.getElementById('capital-page-num');
    const infoEl = document.getElementById('tbl-capital-info');
    const tbody = document.getElementById('tbl-capital-body');
    const totalEl = document.getElementById('tbl-capital-total');
    const availableEl = document.getElementById('capital-available');

    const openBtn = document.querySelector('[data-open-modal="#modal-capital"]');
    const modal = document.getElementById('modal-capital');
    const form = document.getElementById('form-capital');
    const saveBtn = document.getElementById('btn-validate-capital');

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

    function rowActions(item){
      const wrap = document.createElement('div');
      wrap.style.display='flex';
      wrap.style.gap='6px';
      const edit = document.createElement('button');
      edit.className = 'btn btn-primary';
      edit.textContent = 'Editar';
      edit.addEventListener('click', ()=> openEdit(item));
      const del = document.createElement('button');
      del.className = 'btn btn-danger';
      del.textContent = 'Eliminar';
      del.addEventListener('click', ()=> destroy(item.id));
      wrap.append(edit, del);
      return wrap;
    }

    async function fetchList(){
      const url = new URL("<?php echo e(route('agencies.capital.data')); ?>", window.location.origin);
      url.searchParams.set('page', state.page);
      url.searchParams.set('pageSize', state.pageSize);
      url.searchParams.set('search', state.search);
      const res = await fetch(url, { headers: { 'Accept':'application/json' } });
      const data = await res.json();
      renderTable(data.items || []);
      setPager(data.total || 0);
    }

    async function fetchAvailable(){
      const res = await fetch("<?php echo e(route('agencies.capital.available')); ?>", { headers: { 'Accept':'application/json' }});
      if (res.ok){
        const d = await res.json();
        availableEl.textContent = currency(d.available || 0);
      }
    }

    async function loadAgencies(){
      const sel = document.getElementById('cap_agencia');
      sel.innerHTML = '<option value="">Seleccionar</option>';
      const res = await fetch("<?php echo e(route('agencies.agency.options')); ?>", { headers: { 'Accept':'application/json' }});
      if (res.ok){
        const list = await res.json();
        for (const it of list){
          const opt = document.createElement('option');
          opt.value = it.agencia;
          opt.textContent = it.agencia;
          sel.appendChild(opt);
        }
      }
    }

    function renderTable(items){
      tbody.innerHTML = '';
      let subtotal = 0;
      if (!items.length){
        const tr = document.createElement('tr');
        tr.className = 'empty';
        const td = document.createElement('td');
        td.colSpan = 5;
        td.textContent = 'No data available in table';
        tr.appendChild(td);
        tbody.appendChild(tr);
        totalEl.textContent = currency(0);
        return;
      }
      for (const it of items){
        subtotal += Number(it.saldo||0);
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${it.agencia ?? ''}</td>
          <td>${currency(it.saldo)}</td>
          <td>${it.registrado_por ?? ''}</td>
          <td>${(it.created_at||'').substring(0,10)}</td>
          <td></td>
        `;
        tr.lastElementChild.appendChild(rowActions(it));
        tbody.appendChild(tr);
      }
      totalEl.textContent = currency(subtotal);
    }

    function openCreate(){
      form.reset();
      [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
      modal.classList.add('open');
      saveBtn.onclick = ()=> save();
    }
    function openEdit(item){
      form.reset();
      [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
      document.getElementById('cap_agencia').value = item.agencia;
      document.getElementById('saldo').value = item.saldo;
      modal.classList.add('open');
      saveBtn.onclick = ()=> save(item.id);
    }
    function closeModal(){ modal.classList.remove('open'); }

    async function save(id){
      const payload = {
        agencia: form.agencia.value,
        saldo: form.saldo.value,
      };
      [...form.querySelectorAll('.error')].forEach(e=> e.textContent='');
      const endpoint = id ? `<?php echo e(url('agencias/capital')); ?>/${id}` : `<?php echo e(url('agencias/capital')); ?>`;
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
      await Promise.all([fetchList(), fetchAvailable()]);
    }

    async function destroy(id){
      if (!confirm('¿Eliminar este registro de capital?')) return;
      const endpoint = `<?php echo e(url('agencias/capital')); ?>/${id}`;
      const res = await fetch(endpoint, { method:'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }});
      if (!res.ok){ alert('No se pudo eliminar'); return; }
      await Promise.all([fetchList(), fetchAvailable()]);
    }

    // Events
    pageSizeEl.addEventListener('change', ()=> { state.pageSize = parseInt(pageSizeEl.value,10); state.page = 1; fetchList(); });
    searchEl.addEventListener('input', ()=> { state.search = searchEl.value; state.page = 1; fetchList(); });
    prevBtn.addEventListener('click', ()=> { if (state.page>1){ state.page--; fetchList(); }});
    nextBtn.addEventListener('click', ()=> { state.page++; fetchList(); });
    if (openBtn) openBtn.addEventListener('click', ()=> { openCreate(); });
    document.body.addEventListener('click', function(ev){ if (ev.target.matches('[data-close-modal]')) closeModal(); });
    document.addEventListener('keydown', e=> { if (e.key==='Escape') closeModal(); });

    // Init
    loadAgencies();
    fetchAvailable();
    fetchList();
  })();
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ML\resources\views/agencies/capital.blade.php ENDPATH**/ ?>