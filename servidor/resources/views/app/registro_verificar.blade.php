@extends('app.layout')

@section('titulo', 'Verificar y Crear Contraseña — PuntoKampus UTB')

@section('content')

    <div style="max-width: 460px; margin: 2rem auto;">
        <div class="card" style="padding: 1.5rem 1.35rem; border-radius: var(--radius-lg);">
            <div style="text-align: center; margin-bottom: 1.15rem;">
                <div style="width:52px; height:52px; border-radius:16px; background:var(--verde-pastel); color:var(--verde-principal); display:flex; align-items:center; justify-content:center; margin:0 auto 0.6rem;">
                    <x-pk-icon name="lock" size="24" />
                </div>
                <h1 style="font-size: 1.35rem; font-weight: 800; color: var(--primary); margin: 0;">Crea tu Contraseña</h1>
                <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0.35rem 0 0;">
                    Enviamos un código a <strong>{{ $correo }}</strong>
                </p>
            </div>

            <form method="POST" action="/app/registro/verificar">
                @csrf
                <div style="text-align: left; margin-bottom: 1.15rem;">
                    <label for="codigo" style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">
                        Código de 6 dígitos
                    </label>
                    <input type="text" id="codigo" name="codigo" placeholder="000000" maxlength="6" required
                           style="width:100%; padding:0.75rem 1rem; border:1.5px solid var(--border); border-radius:10px; font-size:1.3rem; letter-spacing: 6px; text-align: center; font-weight: 700;"
                           value="{{ old('codigo') }}" autofocus>
                </div>

                <div style="text-align: left; margin-bottom: 1.15rem;">
                    <label for="nombres" style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">
                        Tu Nombre Completo
                    </label>
                    <input type="text" id="nombres" name="nombres" placeholder="Ej. Juan Pérez"
                           class="form-control" style="width:100%; padding:0.75rem 1rem; border:1.5px solid var(--border); border-radius:10px; font-size:0.95rem;"
                           value="{{ old('nombres') }}">
                </div>

                <div style="text-align: left; margin-bottom: 1.35rem;">
                    <label for="contrasena" style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">
                        Crea tu Contraseña
                    </label>
                    <div style="position: relative;">
                        <input type="password" id="contrasena" name="contrasena" placeholder="Mínimo 12 caracteres" required minlength="12" maxlength="128"
                               autocomplete="new-password"
                               class="form-control" style="width:100%; padding:0.75rem 2.5rem 0.75rem 1rem; border:1.5px solid var(--border); border-radius:10px; font-size:0.95rem;">
                        <button type="button" onclick="togglePass('contrasena')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--icono-inactivo); display:flex;" aria-label="Mostrar u ocultar contraseña">
                            <x-pk-icon name="eye" size="18" />
                        </button>
                    </div>
                    <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.3rem; display:block;">
                        Tu navegador podrá guardar esta contraseña para entrar con un toque.
                    </span>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; font-size: 1rem; min-height:46px; border-radius:10px; font-weight:700;">
                    Completar Registro y Entrar →
                </button>
            </form>

            <div style="margin-top: 1.25rem; text-align: center;">
                <a href="/app/registro" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none;">
                    ← Cambiar correo
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }
    </script>

@endsection
