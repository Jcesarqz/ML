@extends('layouts.app')
@section('title','Ubigeo')
@section('content')
<div class="cards single">
  <div class="card">
    <div class="card-header">Importar Ubigeo (Departamentos / Provincias / Distritos)</div>
    <div class="card-body">
      @if(session('status'))
        <div class="alert" style="background:#e7f6ee;color:#2e7d32;padding:10px;border-radius:8px;margin-bottom:12px;">{{ session('status') }}</div>
      @endif
      <p>Pega el contenido CSV aquÃ­ con cabecera:</p>
      <pre style="background:#f7f8ff;border:1px solid #ececf5;padding:10px;border-radius:8px;overflow:auto">department_code,department_name,province_code,province_name,district_code,district_name
12,JunÃ­n,1201,Huancayo,120101,Huancayo
...</pre>
      <form method="POST" action="{{ route('config.ubigeo.import') }}">
        @csrf
        <label><input type="checkbox" name="truncate" value="1"> Limpiar tablas antes de importar</label>`n        <textarea name="csv" rows="18" placeholder="Pega aquÃ­ el CSV completo" style="width:100%;margin-top:8px"></textarea>
        <div style="margin-top:10px;display:flex;gap:8px;justify-content:flex-end">
          <button class="btn btn-primary" type="submit">Importar</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@endpush
