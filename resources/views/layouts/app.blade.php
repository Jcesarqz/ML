<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Panel') - Crediasciende</title>
    <link rel="icon" href="/favicon.ico">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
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
            <a href="{{ route('simulator.index') }}" class="menu-item {{ request()->routeIs('simulator.*') ? 'active' : '' }}">
                <span class="icon" aria-hidden="true">📈</span>
                <span>Simulador de Créditos</span>
            </a>
            <a href="#" class="menu-item disabled">
                <span class="icon">💸</span><span>Pagos</span>
            </a>
            <a href="{{ route('requests.create') }}" class="menu-item {{ request()->routeIs('requests.*') ? 'active' : '' }}">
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
            <div class="menu-group {{ request()->routeIs('collab.*') ? 'open' : '' }}">
                <button class="menu-item group-toggle" data-toggle="submenu">
                    <span class="icon">👥</span>
                    <span>Colaboradores</span>
                    <span class="chevron" aria-hidden>▾</span>
                </button>
                <div class="submenu">
                    <a href="{{ route('collab.users') }}" class="menu-item sub {{ request()->routeIs('collab.users') ? 'active' : '' }}">Usuario</a>
                    <a href="{{ route('collab.client_provider') }}" class="menu-item sub {{ request()->routeIs('collab.client_provider') ? 'active' : '' }}">Cliente - Proveedor</a>
                </div>
            </div>
            <div class="menu-group {{ request()->routeIs('config.*') ? 'open' : '' }}">
                <button class="menu-item group-toggle" data-toggle="submenu">
                    <span class="icon">⚙️</span>
                    <span>Configuración</span>
                    <span class="chevron" aria-hidden>▾</span>
                </button>
                <div class="submenu">
                    <a href="{{ route('config.cartera') }}" class="menu-item sub {{ request()->routeIs('config.cartera') ? 'active' : '' }}">Cartera</a>
                    <a href="{{ route('config.control') }}" class="menu-item sub {{ request()->routeIs('config.control') ? 'active' : '' }}">Control de Cartera</a>
                    <a href="{{ route('config.cargo') }}" class="menu-item sub {{ request()->routeIs('config.cargo') ? 'active' : '' }}">Cargo</a>
                    <a href="{{ route('config.modalidad') }}" class="menu-item sub {{ request()->routeIs('config.modalidad') ? 'active' : '' }}">Modalidad</a>
                    <a href="{{ route('config.feriados') }}" class="menu-item sub {{ request()->routeIs('config.feriados') ? 'active' : '' }}">Feriados</a>
                    <a href="{{ route('config.empresa') }}" class="menu-item sub {{ request()->routeIs('config.empresa') ? 'active' : '' }}">Empresa</a>
                </div>
            </div>
            <div class="menu-group {{ request()->routeIs('agencies.*') ? 'open' : '' }}">
                <button class="menu-item group-toggle" data-toggle="submenu">
                    <span class="icon">🏢</span>
                    <span>Agencias</span>
                    <span class="chevron" aria-hidden>▾</span>
                </button>
                <div class="submenu">
                    <a href="{{ route('agencies.aporte') }}" class="menu-item sub {{ request()->routeIs('agencies.aporte') ? 'active' : '' }}">Aporte</a>
                    <a href="{{ route('agencies.capital') }}" class="menu-item sub {{ request()->routeIs('agencies.capital') ? 'active' : '' }}">Capital</a>
                    <a href="{{ route('agencies.index') }}" class="menu-item sub {{ request()->routeIs('agencies.index') ? 'active' : '' }}">Agencias</a>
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
            @yield('content')
        </div>
    </main>
</div>
@stack('modals')
<script src="{{ asset('js/simulator.js') }}" defer></script>
@stack('scripts')
</body>
</html>
