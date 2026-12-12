<style>
    .eventos-mod-nav-wrapper {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto 24px;
        padding: 0 20px;
    }

    .eventos-mod-nav-superior {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 10px;
    }

    .btn-regresar-panel {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border: 1px solid #d8c4ca;
        border-radius: 8px;
        background: #fff;
        color: #711b32;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-regresar-panel:hover {
        background: #f8eef1;
        border-color: #711b32;
    }

    .eventos-mod-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 10px;
        border: 1px solid #eadde1;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(70, 20, 38, .04);
    }

    .eventos-mod-nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 160px;
        padding: 11px 22px;
        border: 1px solid transparent;
        border-radius: 8px;
        color: #6b5360;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .eventos-mod-nav a:hover {
        background: #f8eef1;
        color: #711b32;
    }

    .eventos-mod-nav a.activo {
        background: #711b32;
        color: #fff;
        border-color: #711b32;
        box-shadow: 0 2px 5px rgba(113, 27, 50, .18);
    }

    @media (max-width: 600px) {
        .eventos-mod-nav-wrapper {
            padding: 0 12px;
        }

        .eventos-mod-nav {
            display: grid;
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .eventos-mod-nav a {
            width: 100%;
        }
    }
</style>

@php
    $seccionActiva = $seccion ?? '';
@endphp

<div class="eventos-mod-nav-wrapper">

    <div class="eventos-mod-nav-superior">
        <a href="{{ route('dashboard') }}" class="btn-regresar-panel">
            ← Regresar al panel de inicio
        </a>
    </div>

    <nav class="eventos-mod-nav" aria-label="Navegación del módulo">

        <a href="{{ route('eventos.index') }}"
           class="{{ $seccionActiva === 'eventos' ? 'activo' : '' }}">
            Eventos
        </a>

        <a href="{{ route('eventos.calendario') }}"
           class="{{ $seccionActiva === 'calendario' ? 'activo' : '' }}">
            Calendario
        </a>

        <a href="{{ route('notificaciones.index') }}"
           class="{{ $seccionActiva === 'notificaciones' ? 'activo' : '' }}">
            Notificaciones
        </a>

    </nav>
</div>
