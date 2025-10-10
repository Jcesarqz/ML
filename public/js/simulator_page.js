(() => {
  function $(sel){ return document.querySelector(sel); }
  function num(val){ const s=String(val??'').replace(',','.'); const x=parseFloat(s); return isNaN(x)?0:x; }
  function money(n){ return 'S/ ' + Number(n||0).toLocaleString('es-PE',{minimumFractionDigits:2,maximumFractionDigits:2}); }

  function addPeriods(startStr, period, n){
    if (!startStr) return '';
    const d = new Date(startStr);
    if (isNaN(d)) return '';
    const out = new Date(d.getTime());
    if (period === 'mensual') out.setMonth(out.getMonth()+n);
    else if (period === 'quincenal') out.setDate(out.getDate()+15*n);
    else if (period === 'semanal') out.setDate(out.getDate()+7*n);
    else out.setDate(out.getDate()+n); // diario
    const yyyy = out.getFullYear();
    const mm = String(out.getMonth()+1).padStart(2,'0');
    const dd = String(out.getDate()).padStart(2,'0');
    return `${yyyy}-${mm}-${dd}`;
  }

  function calc(){
    const amount = num($('#amount').value);
    const periodicity = $('#periodicity').value; // diario|semanal|quincenal|mensual
    const term = parseInt(($('#term').value||'0').toString(),10);
    const rate = num($('#rate').value); // porcentaje ingresado
    const rateType = $('#rate_type').value; // flat|compuesta
    if (!(amount>0) || !(term>0) || !(rate>=0)) return;

    let interest = 0, total = 0, installment = 0;
    if (rateType === 'flat') {
      // Interés simple directo sobre capital total
      interest = amount * (rate/100);
      total = amount + interest;
      installment = total / term;
    } else {
      // Compuesa por período: la tasa ingresada se interpreta por período
      const i = rate/100;
      total = amount * Math.pow(1+i, term);
      interest = total - amount;
      installment = total / term;
    }

    $('#interest').value = money(interest);
    $('#total').value = money(total);
    $('#installment').value = money(installment);

    // Fechas
    const start = $('#start_date').value || new Date().toISOString().slice(0,10);
    const end = addPeriods(start, periodicity, term);
    if (end) $('#end_date').value = end;
  }

  document.addEventListener('DOMContentLoaded', () => {
    // Fecha inicio por defecto hoy
    const today = new Date().toISOString().slice(0,10);
    const s = $('#start_date'); if (s && !s.value) s.value = today;
    // Calcular al hacer clic
    const btn = document.querySelector('button.btn.btn-primary');
    if (btn) btn.addEventListener('click', (e)=>{ e.preventDefault(); calc(); });
    // Recalcular fecha fin cuando cambian estos
    ['start_date','periodicity','term'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.addEventListener('change', () => {
        const start = $('#start_date').value || today;
        const end = addPeriods(start, $('#periodicity').value, parseInt($('#term').value||'0',10));
        if (end) $('#end_date').value = end;
      });
    });
  });
})();

