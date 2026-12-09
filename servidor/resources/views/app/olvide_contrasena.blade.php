@extends('app.layout')

@section('titulo', 'Recuperar Contraseña — PuntoKampus UTB')

@section('content')

    <div style="max-width: 440px; margin: 1.5rem auto;">
        <div class="card" style="padding: 2rem 1.75rem; border-radius: 24px; box-shadow: var(--shadow-lg);">
            <div style="text-align: center; margin-bottom: 1.35rem;">
                <img src="/images/nutria_curiosa.png" alt="Mascota PuntoKampus" width="82" height="102" style="object-fit:contain; margin: 0 auto 0.35rem; display:block;">
                <h1 style="font-size: 1.4rem; font-weight: 800; color: var(--primary); margin: 0;">Recuperar Contraseña</h1>
                <p style="font-size: 0.86rem; color: var(--text-muted); margin: 0.3rem 0 0;">
                    Ingresa tu correo institucional para enviarte un código de restablecimiento.
                </p>
            </div>

            @if($errors->any())
                <div style="background: #fce8e6; color: #c5221f; padding: 0.85rem 1rem; border-radius: 8px; font-size: 0.88rem; margin-bottom: 1.25rem;">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/app/olvide-contrasena/codigo">
                @csrf
                <div style="text-align: left; margin-bottom: 1.25rem;">
                    <label for="correo" style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">
                        Correo Institucional UTB
                    </label>
                    <input type="email" id="correo" name="correo" placeholder="ejemplo@est.utb.edu.ec" required
                           autocomplete="email"
                           class="form-control" style="width:100%; padding:0.75rem 1rem; border:1.5px solid var(--border); border-radius:10px; font-size:0.95rem;"
                           value="{{ old('correo') }}" autofocus>
                    <span style="font-size: 0.78rem; color: var(--text-muted); margin-top: 0.4rem; display:block;">
                        Te enviaremos un código de 6 dígitos para validar tu cuenta.
                    </span>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; font-size: 0.96rem; min-height:46px; border-radius:14px; font-weight:700;">
                    <x-pk-icon name="mail" size="18" />
                    Enviar código de recuperación
                </button>
            </form>

            <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem; color: var(--text-muted);">
                ¿Recordaste tu contraseña? 
                <a href="/app/login" style="color: var(--primary); font-weight: 700; text-decoration: none;">
                    Volver a iniciar sesión
                </a>
            </div>
        </div>
    </div>

@endsection
