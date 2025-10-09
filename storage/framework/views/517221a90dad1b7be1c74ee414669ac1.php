
<?php $__env->startSection('title','Usuarios - Administradores'); ?>
<?php $__env->startSection('content'); ?>
<div class="cards single">
  <div class="card">
    <div class="card-header">Lista de Usuarios - Administradores</div>
    <div class="card-body">
      <div class="table-toolbar">
        <div class="left">
          <label>Show
            <select class="tbl-page-size" id="users-page-size">
              <option>10</option>
              <option>25</option>
              <option>50</option>
            </select>
            entries
          </label>
        </div>
        <div class="right">
          <label>Search:
            <input type="text" class="tbl-search" id="users-search" placeholder="">
          </label>
          <button class="btn btn-success" data-open-modal="#modal-user">+ Agregar</button>
        </div>
      </div>

      <div class="table-wrap">
        <table class="table" id="tbl-users">
          <thead>
            <tr>
              <th>Usuario</th>
              <th>Agencia</th>
              <th>Cargo</th>
              <th>Dni</th>
              <th>Telefono</th>
              <th>Email</th>
              <th>estado</th>
              <th style="width:160px">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbl-users-body">
            <tr class="empty">
              <td colspan="8">No data available in table</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="table-footer">
        <div class="info" id="tbl-users-info">Showing 0 to 0 of 0 entries</div>
        <div class="pager">
          <button class="btn btn-light" id="users-prev" disabled>Previous</button>
          <span id="users-page-num" class="page-num">1</span>
          <button class="btn btn-light" id="users-next" disabled>Next</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<div class="modal" id="modal-user" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="document">
    <div class="modal-header">
      <div class="modal-title">Nuevo registro</div>
      <button type="button" class="modal-close" aria-label="Cerrar" data-close-modal>×</button>
    </div>
    <div class="modal-body">
      <form id="form-user" action="#" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <div class="form-grid" style="grid-template-columns:1fr 1fr;">
          <div class="form-group">
            <label for="us_cargo">Cargo</label>
            <select id="us_cargo" name="cargo">
              <option value="">Seleccionar</option>
              <option>Super administrador</option>
              <option>Analista</option>
              <option>Cajero</option>
              <option>Administrador</option>
            </select>
            <small class="error" data-error-for="cargo"></small>
          </div>
          <div class="form-group">
            <label for="us_nombre">Nombre</label>
            <input type="text" id="us_nombre" name="nombre" />
            <small class="error" data-error-for="nombre"></small>
          </div>
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="us_apellido">Apellido</label>
            <input type="text" id="us_apellido" name="apellido" />
            <small class="error" data-error-for="apellido"></small>
          </div>
          <div class="form-group">
            <label for="us_dni">DNI</label>
            <input type="text" id="us_dni" name="dni" />
          </div>
          <div class="form-group">
            <label for="us_ruc">RUC</label>
            <input type="text" id="us_ruc" name="ruc" />
          </div>
          <div class="form-group">
            <label for="us_tel">Telefono</label>
            <input type="text" id="us_tel" name="telefono" />
          </div>
          <div class="form-group">
            <label for="us_email">Email</label>
            <input type="email" id="us_email" name="email" />
          </div>
          <div class="form-group">
            <label for="us_sexo">Sexo</label>
            <select id="us_sexo" name="sexo">
              <option value="">Seleccionar</option>
              <option>Masculino</option>
              <option>Femenino</option>
              <option>Otro</option>
            </select>
          </div>
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="us_dir">Dirección</label>
            <textarea id="us_dir" name="direccion" rows="2"></textarea>
          </div>
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="us_ref">Referencia</label>
            <textarea id="us_ref" name="referencia" rows="2"></textarea>
          </div>
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="us_agencia">Agencia</label>
            <select id="us_agencia" name="agencia"></select>
            <small class="error" data-error-for="agencia"></small>
          </div>
          <div class="form-group">
            <label for="us_estado">estado</label>
            <select id="us_estado" name="estado">
              <option value="Activo" selected>Activo</option>
              <option value="Inactivo">Inactivo</option>
            </select>
          </div>
          <div class="form-group" style="grid-column:1 / -1;">
            <label for="us_perfil">Perfil</label>
            <input type="file" id="us_perfil" name="perfil" accept="image/*" />
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-light" type="button" data-close-modal>Cerrar</button>
      <button class="btn btn-success" type="button" id="btn-validate-user">Validar registro</button>
    </div>
  </div>
</div>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/collaborators.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ML\resources\views/collaborators/users.blade.php ENDPATH**/ ?>