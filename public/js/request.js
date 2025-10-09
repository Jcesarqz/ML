(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const $ = (s) => document.querySelector(s);

  const format2 = (n)=> Number(n||0).toLocaleString('es-PE', {minimumFractionDigits:2, maximumFractionDigits:2});

  // Fecha por defecto hoy
  const f = $('#sol-fecha');
  if (f) f.value = new Date().toISOString().slice(0,10);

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
  function calc(){
    const importe = parseFloat($('#pr_importe').value||'0');
    const tasaAnual = (parseFloat($('#pr_tasa').value||'0'))/100;
    const periodo = $('#pr_periodo').value;
    const n = parseInt($('#pr_plazo').value||'0');
    if (!(importe>0) || !(tasaAnual>=0) || !(n>0)) return;
    const perYear = periodo==='Mensual'?12 : periodo==='Quincenal'?24 : periodo==='Semanal'?52 : 360;
    const i = tasaAnual / perYear; // tasa por periodo
    let cuota = 0;
    if (i>0) cuota = importe * (i*Math.pow(1+i,n)) / (Math.pow(1+i,n)-1);
    else cuota = importe / n;
    const total = cuota * n;
    $('#pr_cuota').value = format2(cuota);
    $('#pr_total').value = format2(total);
    $('#pr_tea').value = (tasaAnual*100).toFixed(2);
    $('#pr_tcea').value = (tasaAnual*100).toFixed(2); // placeholder igual a TEA
  }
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
