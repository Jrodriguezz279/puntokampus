@extends('app.layout')

@section('titulo', 'Mi Cuenta — PuntoKampus')

@section('content')

    <div style="max-width: 520px; margin: 0.5rem auto;">
        <div class="card" style="text-align: center; padding: 1.65rem 1.25rem; border-radius:24px;">
            <div style="width: 78px; height: 78px; border-radius: 9999px; background: linear-gradient(135deg, var(--lila-pastel) 0%, #DFCEF0 100%); color: var(--verde-principal); font-size: 1.85rem; font-weight: 800; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem; box-shadow: 0 6px 16px -4px rgba(25, 41, 29, 0.14); border: 2px solid var(--blanco);">
                {{ mb_strtoupper(mb_substr($usuario->nombres ?: $usuario->correo, 0, 1)) }}
            </div>
            <h1 style="font-size: 1.25rem; font-weight: 800; margin:0; color:var(--texto-principal);">{{ $usuario->nombres ?: 'Estudiante UTB' }}</h1>
            <div style="display:inline-block; background:var(--crema); border:1px solid var(--borde); border-radius:9999px; padding:0.2rem 0.85rem; font-size: 0.82rem; color: var(--texto-secundario); font-weight:600; margin-top:0.45rem;">
                {{ $usuario->correo }}
            </div>
            @if ($usuario->facultad)
                <div style="margin-top:0.55rem;">
                    <span class="badge badge-matriculado">
                        <x-pk-icon name="graduation" size="13" />
                        <span>{{ $usuario->carrera }} (Semestre {{ $usuario->semestre }})</span>
                    </span>
                </div>
            @endif
            @if ($usuario->estrellasPromedioComprador())
                <div style="margin-top:0.5rem;">
                    <span class="badge" style="background:var(--durazno-pastel); color:var(--texto-principal);">
                        <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                        <span>{{ number_format($usuario->estrellasPromedioComprador(), 1) }} ({{ $usuario->estrellasTotalComprador() }} calificaciones como comprador)</span>
                    </span>
                </div>
            @endif
        </div>

        <div class="card" style="padding: 0; overflow: hidden; border-radius:22px;">
            <a href="/app/favoritos" style="display:flex; justify-content:space-between; align-items:center; padding:0.95rem 1.2rem; text-decoration:none; color:inherit; border-bottom:1px solid var(--borde); transition: background 0.15s;" onmouseover="this.style.background='var(--crema)'" onmouseout="this.style.background='transparent'">
                <span style="display:inline-flex; align-items:center; gap:0.65rem; font-weight:600; font-size:0.92rem;">
                    <x-pk-icon name="heart" size="18" style="color:var(--verde-principal);" />
                    <span>Mis Favoritos</span>
                </span>
                <x-pk-icon name="chevron-right" size="16" style="color:var(--icono-inactivo);" />
            </a>
            <a href="/privacidad" style="display:flex; justify-content:space-between; align-items:center; padding:0.95rem 1.2rem; text-decoration:none; color:inherit; border-bottom:1px solid var(--borde); transition: background 0.15s;" onmouseover="this.style.background='var(--crema)'" onmouseout="this.style.background='transparent'">
                <span style="display:inline-flex; align-items:center; gap:0.65rem; font-weight:600; font-size:0.92rem;">
                    <x-pk-icon name="shield" size="18" style="color:var(--verde-principal);" />
                    <span>Política de Privacidad</span>
                </span>
                <x-pk-icon name="chevron-right" size="16" style="color:var(--icono-inactivo);" />
            </a>
            <a href="/borrar-cuenta" style="display:flex; justify-content:space-between; align-items:center; padding:0.95rem 1.2rem; text-decoration:none; color:var(--notificacion); transition: background 0.15s;" onmouseover="this.style.background='#FDECEC'" onmouseout="this.style.background='transparent'">
                <span style="display:inline-flex; align-items:center; gap:0.65rem; font-weight:600; font-size:0.92rem;">
                    <x-pk-icon name="trash" size="18" />
                    <span>Eliminar mi cuenta</span>
                </span>
                <x-pk-icon name="chevron-right" size="16" style="color:var(--icono-inactivo);" />
            </a>
        </div>

        <form method="POST" action="/app/cuenta/salir">
            @csrf
            <button type="submit" class="btn btn-secondary" style="width:100%; border-radius:9999px; background:var(--verde-pastel); border-color:transparent; color:var(--texto-principal); font-weight:700; height:44px;">
                <x-pk-icon name="logout" size="17" />
                <span>Cerrar sesión</span>
            </button>
        </form>
    </div>

@endsection
