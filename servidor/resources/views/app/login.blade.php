@extends('app.layout')

@section('titulo', 'Iniciar Sesión — PuntoKampus UTB')

@section('content')

    <div style="max-width: 460px; margin: 2rem auto;">
        <div class="card" style="padding: 2.25rem 2rem; border-radius: 16px;">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <img src="/images/nutria_saludo.png" alt="Mascota PuntoKampus" width="96" height="118" style="object-fit:contain; margin: 0 auto 0.35rem; display:block;">
                <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--primary); margin: 0;">Iniciar Sesión</h1>
                <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0.35rem 0 0;">
                    Comunidad universitaria de la Universidad Técnica de Babahoyo.
                </p>
            </div>

            @if(session('mensaje'))
                <div style="background: var(--verde-pastel); color: var(--primary); padding: 0.85rem 1rem; border-radius: 12px; font-size: 0.88rem; margin-bottom: 1.25rem; font-weight: 600; display:flex; align-items:center; gap:0.5rem;">
                    <x-pk-icon name="check-circle" size="18" />
                    <span>{{ session('mensaje') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div style="background: #fce8e6; color: #c5221f; padding: 0.85rem 1rem; border-radius: 8px; font-size: 0.88rem; margin-bottom: 1.25rem;">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/app/login/entrar">
                @csrf
                <div style="text-align: left; margin-bottom: 0.9rem;">
                    <label for="correo" style="display:block; font-size: 0.82rem; font-weight: 600; margin-bottom: 0.3rem;">
                        Correo Institucional UTB
                    </label>
                    <input type="email" id="correo" name="correo" placeholder="ejemplo@est.utb.edu.ec" required
                           autocomplete="username"
                           class="form-control"
                           value="{{ old('correo') }}" autofocus>
                </div>

                <div style="text-align: left; margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.3rem;">
                        <label for="contrasena" style="font-size: 0.82rem; font-weight: 600; margin:0;">
                            Contraseña
                        </label>
                        <a href="/app/olvide-contrasena" style="font-size: 0.78rem; color: var(--primary); text-decoration: none; font-weight: 600;">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>
                    <div style="position: relative;">
                        <input type="password" id="contrasena" name="contrasena" placeholder="••••••••" required
                               autocomplete="current-password"
                               class="form-control" style="padding-right: 2.5rem;">
                        <button type="button" onclick="togglePass('contrasena')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--icono-inactivo); display:flex;" aria-label="Mostrar u ocultar contraseña">
                            <x-pk-icon name="eye" size="18" />
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; height:44px; font-size: 0.95rem;">
                    <span>Iniciar Sesión</span>
                    <x-pk-icon name="arrow-right" size="16" />
                </button>
            </form>

            <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem; color: var(--text-muted);">
                ¿Aún no tienes cuenta? 
                <a href="/app/registro" style="color: var(--primary); font-weight: 700; text-decoration: none;">
                    Crear cuenta con código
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
