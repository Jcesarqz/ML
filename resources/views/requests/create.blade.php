@extends('layouts.app')
@section('title','Solicitud')
@section('content')
<div class="cards single">
  <div class="card">
    <div class="card-header" style="background:#3e4e87;color:#fff">Registro de Solicitud</div>
    <div class="card-body">
                  <div class="form-grid" style="grid-template-columns:1fr; row-gap:12px;">
        <div class="form-group" style="grid-column:1 / -1;">
          <strong>SOLICITUD DE PRÃ‰STAMO NÂº</strong>
          <a href="#" id="sol-num" style="margin-left:8px; color:#2f54eb; text-decoration:underline;"># 1</a>
        </div>

        <div class="form-group" style="grid-column:1 / -1;">
          <div style="display:grid; grid-template-columns:minmax(420px,1fr) 320px; gap:28px; align-items:center;">
            <div style="display:flex; align-items:center; gap:14px;">
              <label style="font-weight:600;">Tipo de PrÃ©stamo:</label>
              <label><input type="radio" name="tipo" value="Nuevo" checked> Nuevo</label>
              <label><input type="radio" name="tipo" value="RenovaciÃ³n"> RenovaciÃ³n</label>
            </div>
            <div style="display:flex; align-items:center; gap:10px; justify-content:flex-start;">
              <label style="font-weight:600;">Fecha de Solicitud:</label>
              <input type="date" id="sol-fecha" />
            </div>
          </div>
        </div>

        <div class="form-group" style="grid-column:1 / -1;">
          <div style="display:flex; flex-wrap:wrap; gap:16px; align-items:center;">
            <label style="font-weight:600;">Modalidad:</label>
            <label><input type="radio" name="modalidad" value="ClÃ¡sico" checked> ClÃ¡sico</label>
            <label><input type="radio" name="modalidad" value="Convenio"> Convenio</label>
            <label><input type="radio" name="modalidad" value="PM Compra de Deuda"> PM Compra de Deuda</label>
            <label><input type="radio" name="modalidad" value="Otro"> Otro</label>
          </div>
        </div>

        <div class="form-group" style="grid-column:1 / -1;">
          <label style="font-weight:600;">Buscar al cliente</label>
          <div style="display:flex; gap:8px;">
            <input type="text" id="buscar-cliente" class="input" placeholder="DNI, nombres y apellidos" style="flex:1" />
            <button id="btn-buscar-cliente" class="btn btn-primary">Buscar</button>
          </div>
        </div>
      </div><div class="section" style="margin-top:18px;">
        <div class="section-title" style="background:#e6f4ef; padding:8px 10px; border-radius:6px;">1. Datos del Titular</div>
        <div class="form-grid" style="grid-template-columns:repeat(4,1fr); column-gap:14px;">
          <div class="form-group"><input type="text" id="ti_nombre" placeholder="Nombres y Apellidos"></div>
          <div class="form-group"><input type="text" id="ti_dni" placeholder="NÃ‚Â° Documento de identidad"></div>
          <div class="form-group"><input type="text" id="ti_ruc" placeholder="NÃ‚Â° de RUC"></div>

          <div class="form-group"><input type="text" id="ti_sbs" placeholder="Condición SBS"></div>
          <div class="form-group"><input type="text" id="ti_sbs_estado" placeholder="Estado SBS" /></div>
          <div class="form-group"><input type="text" id="ti_cony" placeholder="CÃƒÂ³nyuge"></div>
          <div class="form-group" style="display:flex; gap:10px; align-items:center;">
            <label><input type="radio" name="pareja" value="Con pareja"> Con pareja</label>
            <label><input type="radio" name="pareja" value="Sin pareja" checked> Sin pareja</label>
          </div>

          <div class="form-group"><input type="text" id="ti_tel1" placeholder="TelÃƒÂ©fono Personal"></div>
          <div class="form-group"><input type="text" id="ti_tel2" placeholder="TelÃƒÂ©fono Personal"></div>
          <div class="form-group"><input type="email" id="ti_email" placeholder="Correo electrÃƒÂ³nico"></div>

          <div class="form-group" style="grid-column:1 / -1;"><textarea id="ti_dir" rows="2" placeholder="DirecciÃƒÂ³n"></textarea></div>
          <div class="form-group"><select id="ti_dist"><option value="">Distrito</option></select></div>
          <div class="form-group"><select id="ti_prov"><option value="">Provincia</option></select></div>
          <div class="form-group"><select id="ti_depa"><option value="">Departamento</option></select></div>

          <div class="form-group" style="grid-column:1 / -1;"><input type="text" id="ti_ref" placeholder="Referencia"></div>
          <div class="form-group" style="grid-column:1 / -1;"><input type="number" id="ti_ingreso" step="0.01" placeholder="Ingreso Promedio Mensual"></div>
        </div>
      </div>

      <div class="section" style="margin-top:18px;">
        <div class="section-title" style="background:#e6f1f6; padding:8px 10px; border-radius:6px;">2. Datos del PrÃƒÂ©stamo/RenovaciÃƒÂ³n</div>
        <div class="form-grid" style="grid-template-columns:repeat(4,1fr);">
          <div class="form-group"><input type="number" id="pr_importe" step="0.01" placeholder="Importe Solicitado (S/)"></div>
          <div class="form-group"><select id="pr_periodo"><option>Diario</option><option>Semanal</option><option>Quincenal</option><option selected>Mensual</option></select></div>
          <div class="form-group"><input type="number" id="pr_plazo" placeholder="Plazo"></div>
          <div class="form-group"><input type="number" id="pr_gracia" placeholder="DÃƒÂ­as/periodo de gracias"></div>

          <div class="form-group"><input type="number" id="pr_tasa" step="0.01" placeholder="Tasa de interÃƒÂ©s (% anual)"></div>
          <div class="form-group"><input type="number" id="pr_cuota" step="0.01" placeholder="Cuota individual" disabled></div>
          <div class="form-group"><input type="number" id="pr_total" step="0.01" placeholder="Total a pagar" disabled></div>
          <div class="form-group"><input type="text" id="pr_moneda" placeholder="Moneda (S/)"></div>

          <div class="form-group"><input type="date" id="pr_ini" placeholder="Fecha inicio de pago"></div>
          <div class="form-group"><input type="date" id="pr_ult" placeholder="ÃƒÅ¡ltima fecha de pago"></div>
          <div class="form-group"><label><input type="checkbox" id="pr_cuota_protegida"> Cuota Protegida</label></div>
          <div class="form-group"></div>

          <div class="form-group"><input type="number" id="pr_seguro_des" step="0.01" placeholder="Seguro de Desgravamen (%)"></div>
          <div class="form-group"><input type="number" id="pr_seguro_cuota" step="0.01" placeholder="Seguro Cuota Protegida"></div>
          <div class="form-group"><input type="number" id="pr_tea" step="0.01" placeholder="TEA (%)" disabled></div>
          <div class="form-group"><input type="number" id="pr_tcea" step="0.01" placeholder="TCEA (%)" disabled></div>
        </div>
        <div style="display:flex; justify-content:center; margin-top:12px;">
          <button id="btn-calcular" class="btn btn-primary" style="min-width:220px;">Calcular</button>
        </div>
      </div>

      <div class="section" style="margin-top:18px;">
        <div class="section-title" style="background:#e8f0ef; padding:8px 10px; border-radius:6px;">3. Datos del Fiador/Garante</div>
        <div class="form-grid" style="grid-template-columns:repeat(4,1fr); column-gap:14px;">
          <div class="form-group"><input type="text" id="fi_nombre" placeholder="Nombres y Apellidos"></div>
          <div class="form-group">
            <label>RenovaciÃƒÂ³n del PrÃƒÂ©stamo</label>
            <label><input type="radio" name="fi_renov" value="SI"> SI</label>
            <label style="margin-left:10px"><input type="radio" name="fi_renov" value="NO" checked> NO</label>
          </div>
          <div></div>
          <div class="form-group"><input type="text" id="fi_num_prestamo" placeholder="NÃ‚Â° de PrÃƒÂ©stamo vigente"></div>
          <div class="form-group"><input type="number" id="fi_deuda" step="0.01" placeholder="Deuda a la fecha prÃƒÂ©stamo anterior (S/)"></div>
          <div class="form-group"><input type="number" id="fi_monto_neto" step="0.01" placeholder="Monto neto a desembolsar (S/)"></div>
        </div>
        <div style="display:flex; justify-content:center; margin-top:12px;">
          <button id="btn-enviar" class="btn btn-success" style="min-width:220px;">Enviar Solicitud</button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/request.js') }}" defer></script>
@endpush



