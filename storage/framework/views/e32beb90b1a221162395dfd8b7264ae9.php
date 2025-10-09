<?php $__env->startSection('title','Simulador de Créditos'); ?>

<?php $__env->startSection('content'); ?>
    <div class="cards single">
        <div class="card">
            <div class="card-header">Simulador de Crédito</div>
            <div class="card-body">
                <form method="POST" action="#" class="form-grid" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="amount">Monto</label>
                        <input type="number" id="amount" name="amount" placeholder="S/ 5,000">
                    </div>

                    <div class="form-group">
                        <label for="periodicity">Periodo de pago</label>
                        <select id="periodicity" name="periodicity">
                            <option value="diario" selected>Diario</option>
                            <option value="semanal">Semanal</option>
                            <option value="quincenal">Quincenal</option>
                            <option value="mensual">Mensual</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="term">Plazo</label>
                        <input type="number" id="term" name="term" placeholder="12">
                    </div>

                    <div class="form-group">
                        <label for="grace">Días/periodo de gracias</label>
                        <input type="number" id="grace" name="grace" placeholder="0">
                    </div>

                    <div class="form-group">
                        <label for="rate">Tasa de interés</label>
                        <input type="number" id="rate" name="rate" step="0.01" placeholder="10">
                    </div>

                    <div class="form-group">
                        <label for="rate_type">Tipo de tasa</label>
                        <select id="rate_type" name="rate_type">
                            <option value="flat" selected>Simple (plana) sobre capital total</option>
                            <option value="compuesta">Compuesta (mensual → período)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="interest">Interés total</label>
                        <input type="text" id="interest" name="interest" placeholder="—" disabled>
                    </div>

                    <div class="form-group">
                        <label for="total">Total a pagar</label>
                        <input type="text" id="total" name="total" placeholder="—" disabled>
                    </div>

                    <div class="form-group">
                        <label for="installment">Cuota individual</label>
                        <input type="text" id="installment" name="installment" placeholder="—" disabled>
                    </div>

                    <div class="form-group">
                        <label for="start_date">Fecha inicio de pago</label>
                        <input type="date" id="start_date" name="start_date">
                    </div>

                    <div class="form-group">
                        <label for="end_date">Última fecha de pago</label>
                        <input type="date" id="end_date" name="end_date" disabled>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-primary btn-block">Calcular</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/simulator_page.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ML\resources\views/simulator/index.blade.php ENDPATH**/ ?>