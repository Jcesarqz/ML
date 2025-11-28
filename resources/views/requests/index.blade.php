@extends('layouts.app')
@section('title','Solicitudes')
@section('content')
<div class="cards single">
  <div class="card">
    <div class="card-header" style="background:#3e4e87;color:#fff;display:flex;justify-content:space-between;align-items:center;">
      <span>Solicitudes (ultimas 100)</span>
      <a href="{{ route('requests.create') }}" class="btn btn-light">Nueva Solicitud</a>
    </div>
    <div class="card-body">
      <div style="overflow:auto;">
        <table class="table" style="width:100%; min-width:960px;">
          <thead>
            <tr>
              <th>ID</th>
              <th>Fecha</th>
              <th>Titular</th>
              <th>Importe</th>
              <th>Plazo</th>
              <th>Estado</th>
              <th>Score</th>
              <th>Riesgo</th>
              <th>Version</th>
              <th>Fuente</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($solicitudes as $s)
              <tr data-id="{{ $s->id }}">
                <td>{{ $s->id }}</td>
                <td>{{ optional($s->fecha)->format('Y-m-d') }}</td>
                <td>{{ data_get($s->titular,'nombre') ?? '-' }}</td>
                <td>S/ {{ number_format((float) data_get($s->prestamo,'importe',0), 2, '.', ',') }}</td>
                <td>{{ data_get($s->prestamo,'plazo') ?? '-' }}</td>
                <td>{{ $s->estado }}</td>
                <td class="c-score">{{ $s->riesgo_score !== null ? number_format($s->riesgo_score,4,'.',',') : '-' }}</td>
                <td class="c-label">{{ $s->riesgo_label ?? '-' }}</td>
                <td class="c-version">{{ $s->riesgo_version ?? '-' }}</td>
                <td class="c-fuente">
                  @if($s->riesgo_version === 'v0-placeholder')
                    <span style="color:#c0392b; font-weight:600;">placeholder</span>
                  @elseif($s->riesgo_version)
                    <span>modelo</span>
                  @else
                    -
                  @endif
                </td>
                <td>
                  <button class="btn btn-primary btn-score-row">Calcular</button>
                </td>
              </tr>
            @empty
              <tr><td colspan="11" style="text-align:center; padding:18px;">Sin registros. Cree una solicitud o genere datos demo.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div style="margin-top:10px; color:#666; font-size:0.9rem;">Consejo: use el boton "Calcular" para obtener el riesgo con el servicio ML.</div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  async function scoreRow(tr){
    const id = tr.getAttribute('data-id');
    const btn = tr.querySelector('.btn-score-row');
    const prev = btn.textContent; btn.textContent='Calculando...'; btn.disabled=true;
    try{
      const r = await fetch(`/solicitud/${id}/score`, { method:'POST', headers:{'X-CSRF-TOKEN':csrf,'Accept':'application/json'} });
      const d = await r.json(); if (!r.ok || !d.ok) throw new Error(d.error || 'Error');
      tr.querySelector('.c-score').textContent = (d.score ?? '-') ? Number(d.score).toFixed(4) : '-';
      tr.querySelector('.c-label').textContent = d.label ?? '-';
      tr.querySelector('.c-version').textContent = d.version ?? '-';
      const fuenteCell = tr.querySelector('.c-fuente');
      if (fuenteCell){
        const fuente = d.fuente || (d.version === 'v0-placeholder' ? 'placeholder' : null);
        if (fuente === 'placeholder'){
          fuenteCell.innerHTML = '<span style="color:#c0392b; font-weight:600;">placeholder</span>';
        } else if (fuente) {
          fuenteCell.textContent = 'modelo';
        } else {
          fuenteCell.textContent = '-';
        }
      }
    }catch(e){
      alert('No se pudo calcular el riesgo: ' + (e?.message||e));
    }finally{
      btn.textContent = prev; btn.disabled=false;
    }
  }
  document.querySelectorAll('.btn-score-row').forEach(btn => {
    btn.addEventListener('click', (ev)=>{
      ev.preventDefault();
      const tr = ev.target.closest('tr');
      scoreRow(tr);
    });
  });
})();
</script>
@endpush
