(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const $ = (s) => document.querySelector(s);

  const format2 = (n)=> Number(n||0).toLocaleString('es-PE', {minimumFractionDigits:2, maximumFractionDigits:2});

  // Fecha por defecto hoy
  const todayStr = new Date().toISOString().slice(0,10);
  const f = $('#sol-fecha');
  if (f) f.value = todayStr;
  const pIniEl = $('#pr_ini');
  if (pIniEl && !pIniEl.value) pIniEl.value = todayStr;

  // Ubigeo
  async function loadDepas(){
    const r = await fetch('/ubicacion/departamentos'); if (!r.ok) return;
    const data = await r.json(); const sel = $('#ti_depa'); sel.innerHTML = '<option value="">Departamento</option>';
    data.forEach(d=> { const o=document.createElement('option'); o.value=d.id; o.textContent=d.nombre; sel.appendChild(o); });
  }
  async function loadProvs(dep){
    const r = await fetch(`/ubicacion/provincias?department_id=${dep}`); if (!r.ok) return;
    const data = await r.json(); const sel = $('#ti_prov'); sel.innerHTML = '<option value="">Provincia</option>';
    data.forEach(p=> { const o=document.createElement('option'); o.value=p.id; o.textContent=p.nombre; sel.appendChild(o); });
  }
  async function loadDists(prov){
    const r = await fetch(`/ubicacion/distritos?province_id=${prov}`); if (!r.ok) return;
    const data = await r.json(); const sel = $('#ti_dist'); sel.innerHTML = '<option value="">Distrito</option>';
    data.forEach(d=> { const o=document.createElement('option'); o.value=d.id; o.textContent=d.nombre; sel.appendChild(o); });
  }
  $('#ti_depa')?.addEventListener('change', e=> { if (e.target.value) loadProvs(e.target.value); $('#ti_prov').innerHTML='<option>Provincia</option>'; $('#ti_dist').innerHTML='<option>Distrito</option>'; });
  $('#ti_prov')?.addEventListener('change', e=> { if (e.target.value) loadDists(e.target.value); $('#ti_dist').innerHTML='<option>Distrito</option>'; });
  loadDepas();

  // Buscar cliente (usa API existente de clientes)
  async function buscarCliente(){
    const q = $('#buscar-cliente').value.trim(); if (!q) return;
    const url = new URL('/colaboradores/clientes/data', window.location.origin);
    url.searchParams.set('page','1'); url.searchParams.set('pageSize','5'); url.searchParams.set('search', q);
    const r = await fetch(url); if (!r.ok) return alert('No se pudo buscar');
    const data = await r.json();
    if (!data.items || data.items.length===0) return alert('No se encontraron clientes');
    const c = data.items[0]; // primer resultado
    // Rellenar
    $('#ti_nombre').value = `${c.nombre||''} ${c.apellido||''}`.trim();
    $('#ti_dni').value = c.dni||''; $('#ti_ruc').value = c.ruc||''; $('#ti_email').value = c.email||'';
    $('#ti_tel1').value = c.telefono1||''; $('#ti_tel2').value = c.telefono2||''; $('#ti_dir').value = c.direccion||'';
    $('#ti_ref').value = c.referencia||''; $('#ti_sbs').value = c.sbs||''; $('#ti_cony').value = c.conyuge||'';
  }
  $('#btn-buscar-cliente')?.addEventListener('click', (e)=> { e.preventDefault(); buscarCliente(); });

  // Calcular (cuota francesa aproximada)
  function num(val){
    const s = String(val ?? '').replace(',', '.');
    const x = parseFloat(s);
    return isNaN(x) ? 0 : x;
  }

  function addPeriods(startStr, period, n){
    if (!startStr) return '';
    const d = new Date(startStr);
    if (isNaN(d.getTime())) return '';
    const out = new Date(d.getTime());
    if (period === 'Mensual') {
      out.setMonth(out.getMonth() + n);
    } else if (period === 'Quincenal') {
      out.setDate(out.getDate() + 15*n);
    } else if (period === 'Semanal') {
      out.setDate(out.getDate() + 7*n);
    } else { // Diario
      out.setDate(out.getDate() + n);
    }
    const yyyy = out.getFullYear();
    const mm = String(out.getMonth()+1).padStart(2,'0');
    const dd = String(out.getDate()).padStart(2,'0');
    return `${yyyy}-${mm}-${dd}`;
  }

  function calc(){
    const importe = num($('#pr_importe').value);
    const tasaPct = num($('#pr_tasa').value); // tasa directa sobre el préstamo
    const periodo = $('#pr_periodo').value;
    const n = parseInt(($('#pr_plazo').value||'0').toString(), 10);
    if (!(importe>0) || !(tasaPct>=0) || !(n>0)) return;

    // Interés directo: interés = capital * (tasa%/100)
    const interes = importe * (tasaPct/100);
    const total = importe + interes;
    const cuota = total / n;

    $('#pr_cuota').value = cuota.toFixed(2);
    $('#pr_total').value = total.toFixed(2);
    // Fechas
    const iniStr = $('#pr_ini').value || todayStr;
    const finStr = addPeriods(iniStr, periodo, n);
    if (finStr) $('#pr_ult').value = finStr;
    // No llenar TEA/TCEA automáticamente
    $('#pr_tea').value = '';
    $('#pr_tcea').value = '';
  }

  // Actualizar fecha fin cuando cambie inicio/periodo/plazo
  ['pr_ini','pr_periodo','pr_plazo'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', () => {
      const ini = $('#pr_ini').value || todayStr;
      const per = $('#pr_periodo').value;
      const n = parseInt(($('#pr_plazo').value||'0').toString(), 10);
      const fin = addPeriods(ini, per, isNaN(n)?0:n);
      if (fin) $('#pr_ult').value = fin;
    });
  });
  $('#btn-calcular')?.addEventListener('click', (e)=> { e.preventDefault(); calc(); });

  // Enviar
  async function enviar(){
    const payload = {
      tipo: document.querySelector('input[name="tipo"]:checked').value,
      fecha: $('#sol-fecha').value,
      modalidad: document.querySelector('input[name="modalidad"]:checked').value,
      titular: {
        nombre: $('#ti_nombre').value, dni: $('#ti_dni').value, ruc: $('#ti_ruc').value,
        sbs: $('#ti_sbs').value, conyuge: $('#ti_cony').value, pareja: document.querySelector('input[name="pareja"]:checked').value,
        telefono1: $('#ti_tel1').value, telefono2: $('#ti_tel2').value, email: $('#ti_email').value,
        direccion: $('#ti_dir').value, distrito: $('#ti_dist').value, provincia: $('#ti_prov').value, departamento: $('#ti_depa').value,
        referencia: $('#ti_ref').value, ingreso: $('#ti_ingreso').value
      },
      prestamo: {
        importe: $('#pr_importe').value, periodo: $('#pr_periodo').value, plazo: $('#pr_plazo').value, gracia: $('#pr_gracia').value,
        tasa: $('#pr_tasa').value, cuota: $('#pr_cuota').value, total: $('#pr_total').value, moneda: $('#pr_moneda').value,
        inicio: $('#pr_ini').value, ultima: $('#pr_ult').value,
        cuota_protegida: (document.querySelector('input[name="pr_cuota_protegida"]:checked')?.value === 'SI'),
        seg_desgravamen: $('#pr_seguro_des').value, seg_cuota: $('#pr_seguro_cuota').value, tea: $('#pr_tea').value, tcea: $('#pr_tcea').value
      },
      fiador: {
        nombre: $('#fi_nombre').value, renovacion: document.querySelector('input[name="fi_renov"]:checked').value,
        nro_prestamo: $('#fi_num_prestamo').value, deuda_anterior: $('#fi_deuda').value, monto_neto: $('#fi_monto_neto').value
      }
    };
    const res = await fetch('/solicitud', { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'Accept':'application/json'}, body: JSON.stringify(payload) });
    if (!res.ok){ alert('No se pudo enviar'); return; }
    const d = await res.json();
    alert('Solicitud registrada. ID: '+d.id);
  }
  $('#btn-enviar')?.addEventListener('click', (e)=> { e.preventDefault(); enviar(); });
})();
