<?php $__env->startSection('title','Clientes'); ?>
<?php $__env->startSection('content'); ?>
<div class="cards single">
  <div class="card">
    <div class="card-header">Lista de Clientes</div>
    <div class="card-body">
      <div class="table-toolbar">
        <div class="left">
          <label>Show
            <select class="tbl-page-size" id="clients-page-size">
              <option>10</option>
              <option>25</option>
              <option>50</option>
            </select>
            entries
          </label>
        </div>
        <div class="right">
          <label>Search:
            <input type="text" class="tbl-search" id="clients-search" placeholder="">
          </label>
          <button class="btn btn-success" data-open-modal="#modal-client">+ Agregar</button>
        </div>
      </div>

      <div class="table-wrap">
        <table class="table" id="tbl-clients">
          <thead>
            <tr>
              <th>Cliente</th>
              <th>DNI</th>
              <th>Telefono 1</th>
              <th>Telefono 2</th>
              <th>Email</th>
              <th>SBS</th>
              <th>Estado</th>
              <th style="width:160px">Opciones</th>
            </tr>
          </thead>
          <tbody id="tbl-clients-body">
            <tr class="empty">
              <td colspan="8">No data available in table</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="table-footer">
        <div class="info" id="tbl-clients-info">Showing 0 to 0 of 0 entries</div>
        <div class="pager">
          <button class="btn btn-light" id="clients-prev" disabled>Previous</button>
          <span id="clients-page-num" class="page-num">1</span>
          <button class="btn btn-light" id="clients-next" disabled>Next</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<div class="modal" id="modal-client" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="document">
    <div class="modal-header">
      <div class="modal-title">Nuevo registro</div>
      <button type="button" class="modal-close" aria-label="Cerrar" data-close-modal>&times;</button>
    </div>
    <div class="modal-body">
      <form id="form-client" action="#" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <div class="form-grid" style="grid-template-columns:repeat(4,1fr);">
          <div class="form-group">
            <label for="cl_nombre">Nombre</label>
            <input type="text" id="cl_nombre" name="nombre" />
            <small class="error" data-error-for="nombre"></small>
          </div>
          <div class="form-group">
            <label for="cl_apellido">Apellido</label>
            <input type="text" id="cl_apellido" name="apellido" />
          </div>
          <div class="form-group">
            <label for="cl_dni">DNI</label>
            <input type="text" id="cl_dni" name="dni" />
          </div>
          <div class="form-group">
            <label for="cl_ruc">RUC</label>
            <input type="text" id="cl_ruc" name="ruc" />
          </div>

          <div class="form-group">
            <label for="cl_depa">Departamento</label>
            <select id="cl_depa" name="departamento"><option value="">Elegir</option></select>
          </div>
          <div class="form-group">
            <label for="cl_prov">Provincia</label>
            <select id="cl_prov" name="provincia"><option value="">Elegir</option></select>
          </div>
          <div class="form-group">
            <label for="cl_dist">Distrito</label>
            <select id="cl_dist" name="distrito"><option value="">Elegir</option></select>
          </div>
          <div class="form-group">
            <label for="cl_cony">Conyugue</label>
            <input type="text" id="cl_cony" name="conyuge" placeholder="Elegir" />
          </div>

          <div class="form-group">
            <label for="cl_tel1">Telefono 1</label>
            <input type="text" id="cl_tel1" name="telefono1" />
          </div>
          <div class="form-group">
            <label for="cl_tel2">Telefono 2</label>
            <input type="text" id="cl_tel2" name="telefono2" />
          </div>
          <div class="form-group">
            <label for="cl_email">Correo</label>
            <input type="email" id="cl_email" name="email" />
          </div>
          <div class="form-group">
            <label for="cl_sexo">Sexo</label>
            <select id="cl_sexo" name="sexo">
              <option value="">Seleccionar</option>
              <option>Varón</option>
              <option>Mujer</option>
              <option>Otro</option>
            </select>
          </div>

          <div class="form-group">
            <label for="cl_sbs">Calificación SBS</label>
            <select id="cl_sbs" name="sbs">
              <option value="">Elegir</option>
              <option>Normal</option>
              <option>CPP</option>
              <option>Deficiente</option>
              <option>Dudoso</option>
              <option>Pérdida</option>
            </select>
          </div>
          <div class="form-group">
            <label for="cl_estado">Estado</label>
            <select id="cl_estado" name="estado">
              <option value="Activo" selected>Activo</option>
              <option value="Inactivo">Inactivo</option>
            </select>
          </div>
          <div class="form-group" style="grid-column:1 / span 3;">
            <label for="cl_dir">Dirección</label>
            <textarea id="cl_dir" name="direccion" rows="2"></textarea>
          </div>
          <div class="form-group">
            <label for="cl_ref">Referencia</label>
            <textarea id="cl_ref" name="referencia" rows="2"></textarea>
          </div>
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="cl_ub">Ubicación</label>
            <input type="text" id="cl_ub" name="ubicacion" placeholder="lat,lng" />
            <small>Click en el mapa para fijar coordenadas.</small>
            <div id="client-map" style="height:260px; margin-top:8px; border-radius:6px; overflow:hidden; background:#eaeaea"></div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-light" type="button" data-close-modal>Cerrar</button>
      <button class="btn btn-success" type="button" id="btn-validate-client">Validar registro</button>
    </div>
  </div>
</div>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>window.GMAPS_KEY = "<?php echo e(env('GOOGLE_MAPS_KEY', '')); ?>";</script>
<script src="<?php echo e(asset('js/clients.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ML\resources\views/collaborators/client_provider.blade.php ENDPATH**/ ?>