<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title','Panel'); ?> - Crediasciende</title>
    <link rel="icon" href="/favicon.ico">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="logo">CA</div>
            <div class="brand-text">
                <strong>Crediasciende</strong>
                <small>Evaluación crediticia</small>
            </div>
        </div>
        <nav class="menu">
            <div class="menu-title">Menú</div>
            <a href="<?php echo e(route('simulator.index')); ?>" class="menu-item <?php echo e(request()->routeIs('simulator.*') ? 'active' : ''); ?>">
                <span class="icon" aria-hidden="true">📈</span>
                <span>Simulador de Créditos</span>
            </a>
            <a href="#" class="menu-item disabled">
                <span class="icon">💸</span><span>Pagos</span>
            </a>
            <a href="<?php echo e(route('requests.create')); ?>" class="menu-item <?php echo e(request()->routeIs('requests.*') ? 'active' : ''); ?>">
                <span class="icon">📝</span><span>Solicitud</span>
            </a>
            <a href="#" class="menu-item disabled">
                <span class="icon">💳</span><span>Créditos</span>
            </a>
            <a href="#" class="menu-item disabled">
                <span class="icon">🏦</span><span>Desembolso</span>
            </a>
            <a href="#" class="menu-item disabled">
                <span class="icon">🗃️</span><span>Caja</span>
            </a>
            <div class="menu-group <?php echo e(request()->routeIs('collab.*') ? 'open' : ''); ?>">
                <button class="menu-item group-toggle" data-toggle="submenu">
                    <span class="icon">👥</span>
                    <span>Colaboradores</span>
                    <span class="chevron" aria-hidden>▾</span>
                </button>
                <div class="submenu">
                    <a href="<?php echo e(route('collab.users')); ?>" class="menu-item sub <?php echo e(request()->routeIs('collab.users') ? 'active' : ''); ?>">Usuario</a>
                    <a href="<?php echo e(route('collab.client_provider')); ?>" class="menu-item sub <?php echo e(request()->routeIs('collab.client_provider') ? 'active' : ''); ?>">Cliente - Proveedor</a>
                </div>
            </div>
            <div class="menu-group <?php echo e(request()->routeIs('config.*') ? 'open' : ''); ?>">
                <button class="menu-item group-toggle" data-toggle="submenu">
                    <span class="icon">⚙️</span>
                    <span>Configuración</span>
                    <span class="chevron" aria-hidden>▾</span>
                </button>
                <div class="submenu">
                    <a href="<?php echo e(route('config.cartera')); ?>" class="menu-item sub <?php echo e(request()->routeIs('config.cartera') ? 'active' : ''); ?>">Cartera</a>
                    <a href="<?php echo e(route('config.control')); ?>" class="menu-item sub <?php echo e(request()->routeIs('config.control') ? 'active' : ''); ?>">Control de Cartera</a>
                    <a href="<?php echo e(route('config.cargo')); ?>" class="menu-item sub <?php echo e(request()->routeIs('config.cargo') ? 'active' : ''); ?>">Cargo</a>
                    <a href="<?php echo e(route('config.modalidad')); ?>" class="menu-item sub <?php echo e(request()->routeIs('config.modalidad') ? 'active' : ''); ?>">Modalidad</a>
                    <a href="<?php echo e(route('config.feriados')); ?>" class="menu-item sub <?php echo e(request()->routeIs('config.feriados') ? 'active' : ''); ?>">Feriados</a>
                    <a href="<?php echo e(route('config.empresa')); ?>" class="menu-item sub <?php echo e(request()->routeIs('config.empresa') ? 'active' : ''); ?>">Empresa</a>
                </div>
            </div>
            <div class="menu-group <?php echo e(request()->routeIs('agencies.*') ? 'open' : ''); ?>">
                <button class="menu-item group-toggle" data-toggle="submenu">
                    <span class="icon">🏢</span>
                    <span>Agencias</span>
                    <span class="chevron" aria-hidden>▾</span>
                </button>
                <div class="submenu">
                    <a href="<?php echo e(route('agencies.aporte')); ?>" class="menu-item sub <?php echo e(request()->routeIs('agencies.aporte') ? 'active' : ''); ?>">Aporte</a>
                    <a href="<?php echo e(route('agencies.capital')); ?>" class="menu-item sub <?php echo e(request()->routeIs('agencies.capital') ? 'active' : ''); ?>">Capital</a>
                    <a href="<?php echo e(route('agencies.index')); ?>" class="menu-item sub <?php echo e(request()->routeIs('agencies.index') ? 'active' : ''); ?>">Agencias</a>
                </div>
            </div>
        </nav>
    </aside>
    <main class="content">
        <header class="topbar">
            <button class="hamburger" aria-label="Menú">≡</button>
            <div class="user">
                <div class="avatar">A</div>
                <div class="user-info">
                    <div class="user-name">admin</div>
                    <div class="user-role">anónimo</div>
                </div>
            </div>
        </header>

        <div class="page">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</div>
<?php echo $__env->yieldPushContent('modals'); ?>
<script src="<?php echo e(asset('js/simulator.js')); ?>" defer></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ML\resources\views/layouts/app.blade.php ENDPATH**/ ?>