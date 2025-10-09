<?php $__env->startSection('title','Solicitud'); ?>
<?php $__env->startSection('content'); ?>
<div class="cards single">
  <div class="card">
    <div class="card-header" style="background:#3e4e87;color:#fff">Registro de Solicitud</div>
    <div class="card-body">
      <div class="form-grid" style="grid-template-columns:1fr; row-gap:12px;">
        <div class="form-group" style="grid-column:1 / -1;">
          <strong>SOLICITUD DE PR&Eacute;STAMO N&ordm;</strong>
          <a href="#" id="sol-num" style="margin-left:8px; color:#2f54eb; text-decoration:underline;"># 1</a>
        </div>

        <div class="form-group" style="grid-column:1 / -1;">
          <div style="display:grid; grid-template-columns:minmax(420px,1fr) 320px; gap:28px; align-items:center;">
            <div style="display:flex; align-items:center; gap:14px;">
              <label style="font-weight:600;">Tipo de Pr&eacute;stamo:</label>
              <label><input type="radio" name="tipo" value="Nuevo" checked> Nuevo</label>
              <label style="margin-left:10px"><input type="radio" name="tipo" value="Renovacion"> Renovaci&oacute;n</label>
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
            <label><input type="radio" name="modalidad" value="Clasico" checked> Cl&aacute;sico</label>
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
      </div>

      <div class="section" style="margin-top:18px;">
        <div class="section-title" style="background:#e6f4ef; padding:8px 10px; border-radius:6px;">1. Datos del Titular</div>
        <div style="font-weight:600;color:#555;margin:10px 0 4px;">INFORMACI&Oacute;N PERSONAL</div>
        <div class="form-grid" style="grid-template-columns:repeat(3,1fr);">
          <!-- Fila 1 -->
          <div class="form-group"><input type="text" id="ti_nombre" placeholder="Nombres y Apellidos"></div>
          <div class="form-group"><input type="text" id="ti_dni" placeholder="N&ordm; Documento de identidad"></div>
          <div class="form-group"><input type="text" id="ti_ruc" placeholder="N&ordm; de RUC"></div>

          <!-- Fila 2 -->
          <div class="form-group"><input type="text" id="ti_sbs" placeholder="Condici&oacute;n SBS"></div>
          <div class="form-group"><input type="text" id="ti_sbs_estado" placeholder="Estado SBS"></div>
          <div class="form-group" style="display:flex; align-items:center; gap:12px;">
            <input type="text" id="ti_cony" placeholder="C&oacute;nyuge" style="flex:1 1 auto;">
            <div style="display:flex; gap:10px; white-space:nowrap;">
              <label><input type="radio" name="pareja" value="Con pareja"> Con pareja</label>
              <label><input type="radio" name="pareja" value="Sin pareja" checked> Sin pareja</label>
            </div>
          </div>

          <!-- Tel&eacute;fonos -->
          <div style="grid-column:1 / -1; font-weight:600; color:#555; margin:6px 0 4px;">Tel&eacute;fonos</div>
          <div class="form-group"><input type="text" id="ti_tel1" placeholder="Tel&eacute;fono Personal"></div>
          <div class="form-group"><input type="text" id="ti_tel2" placeholder="Tel&eacute;fono Personal"></div>
          <div class="form-group"><input type="email" id="ti_email" placeholder="Correo electr&oacute;nico"></div>

          <div style="grid-column:1 / -1; font-weight:600; color:#555; margin:6px 0 4px;">Direcci&oacute;n</div>
          <div class="form-group" style="grid-column:1 / -1;"><textarea id="ti_dir" rows="2" placeholder="Direcci&oacute;n"></textarea></div>
          <div class="form-group"><select id="ti_dist"><option value="">Distrito</option></select></div>
          <div class="form-group"><select id="ti_prov"><option value="">Provincia</option></select></div>
          <div class="form-group"><select id="ti_depa"><option value="">Departamento</option></select></div>

          <div style="grid-column:1 / -1; font-weight:600; color:#555; margin:10px 0 4px;">Referencia</div>
          <div class="form-group" style="grid-column:1 / -1;"><input type="text" id="ti_ref" placeholder="Referencia"></div>
          <div style="grid-column:1 / -1; font-weight:600; color:#555; margin:10px 0 4px;">Ingreso Promedio Mensual</div>
          <div class="form-group" style="grid-column:1 / -1;"><input type="number" id="ti_ingreso" step="0.01" min="0" placeholder="S/"></div>
        </div>
      </div>

      <div class="section" style="margin-top:18px;">
        <div class="section-title" style="background:#e6f1f6; padding:8px 10px; border-radius:6px;">2. Datos del Pr&eacute;stamo/Renovaci&oacute;n</div>
        <div class="form-grid" style="grid-template-columns:repeat(4,1fr); column-gap:14px;">
          <!-- Fila 1 -->
          <div class="form-group">
            <label>Importe Solicitado</label>
            <input type="number" id="pr_importe" step="0.01" min="0" placeholder="S/">
          </div>
          <div class="form-group">
            <label>Periodo de pago</label>
            <select id="pr_periodo"><option>Diario</option><option>Semanal</option><option>Quincenal</option><option selected>Mensual</option></select>
          </div>
          <div class="form-group">
            <label>Plazo</label>
            <input type="number" id="pr_plazo" min="1" placeholder="">
          </div>
          <div class="form-group">
            <label>D&iacute;as/periodo de gracias</label>
            <input type="number" id="pr_gracia" min="0" placeholder="">
          </div>

          <!-- Fila 2 -->
          <div class="form-group">
            <label>Tasa de inter&eacute;s (% anual)</label>
            <input type="number" id="pr_tasa" step="0.01" min="0" placeholder="">
          </div>
          <div class="form-group">
            <label>Cuota individual</label>
            <input type="number" id="pr_cuota" step="0.01" placeholder="" disabled>
          </div>
          <div class="form-group">
            <label>Total a pagar</label>
            <input type="number" id="pr_total" step="0.01" placeholder="" disabled>
          </div>
          <div class="form-group">
            <label>Moneda</label>
            <input type="text" id="pr_moneda" placeholder="S/">
          </div>

          <!-- Fila 3 -->
          <div class="form-group">
            <label>Fecha inicio de pago</label>
            <input type="date" id="pr_ini">
          </div>
          <div class="form-group">
            <label>&Uacute;ltima fecha de pago</label>
            <input type="date" id="pr_ult">
          </div>
          <div class="form-group">
            <label>Cuota Protegida</label>
            <div style="display:flex; gap:12px; align-items:center;">
              <label><input type="radio" name="pr_cuota_protegida" value="SI"> SI</label>
              <label><input type="radio" name="pr_cuota_protegida" value="NO" checked> NO</label>
            </div>
          </div>
          <div></div>

          <!-- Fila 4 -->
          <div class="form-group">
            <label>Seguro de Desgravamen (%)</label>
            <input type="number" id="pr_seguro_des" step="0.01" min="0" placeholder="">
          </div>
          <div class="form-group">
            <label>Seguro Cuota Protegida</label>
            <input type="number" id="pr_seguro_cuota" step="0.01" min="0" placeholder="">
          </div>
          <div class="form-group">
            <label>TEA (%)</label>
            <input type="number" id="pr_tea" step="0.01" placeholder="%" disabled>
          </div>
          <div class="form-group">
            <label>TCEA (%)</label>
            <input type="number" id="pr_tcea" step="0.01" placeholder="%" disabled>
          </div>
        </div>
        <div style="display:flex; justify-content:center; margin-top:12px;">
          <button id="btn-calcular" class="btn btn-primary" style="min-width:220px;">Calcular</button>
        </div>
      </div>

      <div class="section" style="margin-top:18px;">
        <div class="section-title" style="background:#e8f0ef; padding:8px 10px; border-radius:6px;">3. Datos del Fiador/Garante</div>
        <div class="form-grid" style="grid-template-columns:repeat(3,1fr); column-gap:14px;">
          <!-- Nombre -->
          <div class="form-group" style="grid-column:1 / -1;">
            <label>Nombres y Apellidos</label>
            <input type="text" id="fi_nombre" placeholder="Nombres y Apellidos">
          </div>

          <!-- Aviso importante 1 -->
          <div style="grid-column:1 / -1; background:#fff3cd; color:#856404; border:1px solid #ffeeba; padding:8px 10px; border-radius:6px;">
            <strong>IMPORTANTE:</strong> Autorizo el cargo autom&aacute;tico de la cuota mensual en mi cuenta de ahorros.
          </div>

          <!-- Fila: [espacio] | Renovaci&oacute;n | N&ordm; vigente -->
          <div class="form-group" style="visibility:hidden;">&nbsp;</div>
                    <div class="form-group" style="grid-column:1 / span 1;">
            <label>Renovaci&oacute;n del Pr&eacute;stamo:</label>
            <div style="display:flex; gap:12px; margin-top:6px;">
              <label><input type="radio" name="fi_renov" value="SI"> SI</label>
              <label><input type="radio" name="fi_renov" value="NO" checked> NO</label>
            </div>
          </div>
          <div class="form-group" style="grid-column:2 / span 2;">
            <label>N&ordm; de Pr&eacute;stamo vigente</label>
            <input type="text" id="fi_num_prestamo" placeholder="">
          </div>
          <div class="form-group" style="grid-column:1 / span 1;">
            <label>Deuda a la fecha pr&eacute;stamo anterior</label>
            <input type="number" id="fi_deuda" step="0.01" min="0" placeholder="S/">
          </div>
          <div class="form-group" style="grid-column:2 / span 2;">
            <label>Monto neto a desembolsar</label>
            <input type="number" id="fi_monto_neto" step="0.01" min="0" placeholder="S/">
          </div><div style="grid-column:1 / -1; background:#d1ecf1; color:#0c5460; border:1px solid #bee5eb; padding:8px 10px; border-radius:6px;">
            <strong>IMPORTANTE:</strong> Autorizo a la Financiera a cancelar el pr&eacute;stamo anterior con cargo al desembolso de este pr&eacute;stamo.
          </div>
        </div>

        <div style="display:flex; justify-content:center; margin-top:12px;">
          <button id="btn-enviar" class="btn btn-success" style="min-width:220px;">Enviar Solicitud</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/request.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ML\resources\views/requests/create.blade.php ENDPATH**/ ?>