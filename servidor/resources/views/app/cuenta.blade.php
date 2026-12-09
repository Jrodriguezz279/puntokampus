@extends('app.layout')

@section('titulo', 'Mi Cuenta — PuntoKampus')

@section('content')

    <div style="max-width: 520px; margin: 0.5rem auto;">
        <div class="card" style="text-align: center; padding: 1.5rem 1.25rem;">
            <div style="width: 64px; height: 64px; border-radius: 20px; background: var(--verde-pastel); color: var(--verde-principal); font-size: 1.6rem; font-weight: 800; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.65rem; box-shadow: var(--shadow);">
                {{ mb_strtoupper(mb_substr($usuario->nombres ?: $usuario->correo, 0, 1)) }}
            </div>
            <h1 style="font-size: 1.2rem; font-weight: 800; margin:0;">{{ $usuario->nombres ?: 'Estudiante UTB' }}</h1>
            <p style="font-size: 0.84rem; color: var(--texto-secundario); margin-top:0.2rem;">{{ $usuario->correo }}</p>
            @if ($usuario->facultad)
                <span class="badge badge-matriculado" style="margin-top:0.5rem;">
                    <x-pk-icon name="graduation" size="13" />
                    <span>{{ $usuario->carrera }} (Semestre {{ $usuario->semestre }})</span>
                </span>
            @endif
            @if ($usuario->estrellasPromedioComprador())
                <div style="margin-top:0.55rem;">
                    <span class="badge" style="background:var(--durazno-pastel); color:var(--texto-principal);">
                        <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                        <span>{{ number_format($usuario->estrellasPromedioComprador(), 1) }} ({{ $usuario->estrellasTotalComprador() }} calificaciones como comprador)</span>
                    </span>
                </div>
            @endif
        </div>

        <div class="card" style="padding: 0; overflow: hidden;">
            <a href="/privacidad" style="display:flex; justify-content:space-between; align-items:center; padding:0.9rem 1.15rem; text-decoration:none; color:inherit; border-bottom:1px solid var(--borde); transition: background 0.15s;" onmouseover="this.style.background='var(--crema)'" onmouseout="this.style.background='transparent'">
                <span style="display:inline-flex; align-items:center; gap:0.55rem; font-weight:600; font-size:0.9rem;">
                    <x-pk-icon name="shield" size="17" style="color:var(--verde-principal);" />
                    <span>Política de Privacidad</span>
                </span>
                <x-pk-icon name="chevron-right" size="16" style="color:var(--icono-inactivo);" />
            </a>
            <a href="/borrar-cuenta" style="display:flex; justify-content:space-between; align-items:center; padding:0.9rem 1.15rem; text-decoration:none; color:var(--notificacion); transition: background 0.15s;" onmouseover="this.style.background='#FDECEC'" onmouseout="this.style.background='transparent'">
                <span style="display:inline-flex; align-items:center; gap:0.55rem; font-weight:600; font-size:0.9rem;">
                    <x-pk-icon name="trash" size="17" />
                    <span>Eliminar mi cuenta</span>
                </span>
                <x-pk-icon name="chevron-right" size="16" style="color:var(--icono-inactivo);" />
            </a>
        </div>

        <form method="POST" action="/app/cuenta/salir">
            @csrf
            <button type="submit" class="btn btn-secondary" style="width:100%; color:var(--notificacion); height:42px;">
                <x-pk-icon name="logout" size="17" />
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>

@endsection
