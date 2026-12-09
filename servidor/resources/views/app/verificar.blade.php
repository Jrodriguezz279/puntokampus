@extends('app.layout')

@section('titulo', 'Verificar Código — PuntoKampus')

@section('content')

    <div style="max-width: 450px; margin: 2rem auto;">
        <div class="card" style="text-align: center; padding: 1.75rem 1.5rem; border-radius: var(--radius-lg);">
            <div style="width:56px; height:56px; border-radius:18px; background:var(--verde-pastel); color:var(--verde-principal); display:flex; align-items:center; justify-content:center; margin:0 auto 0.75rem;">
                <x-pk-icon name="mail" size="26" />
            </div>
            <h1 style="font-size: 1.3rem; font-weight: 800; color: var(--primary); margin:0;">Revisa tu correo</h1>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0.45rem 0 1.25rem;">
                Enviamos un código de 6 dígitos a:<br>
                <strong style="color: var(--text);">{{ $correo }}</strong>
            </p>

            <form method="POST" action="/app/login/verificar">
                @csrf
                <div style="margin-bottom: 1.25rem;">
                    <label for="codigo" style="display:block; font-size: 0.82rem; font-weight: 600; margin-bottom: 0.45rem;">
                        Código de 6 dígitos
                    </label>
                    <input type="text" id="codigo" name="codigo" maxlength="6" inputmode="numeric" required
                           class="form-control" style="width: 190px; margin: 0 auto; text-align: center; font-size: 1.65rem; font-weight: 800; letter-spacing: 6px; padding: 0.45rem; border: 2px solid var(--primary); border-radius: 12px;"
                           placeholder="000000" autofocus value="">
                </div>

                <button type="submit" class="btn btn-primary" style="font-size: 0.95rem; height:44px;">
                    <span>Verificar y Entrar</span>
                    <x-pk-icon name="arrow-right" size="16" />
                </button>
            </form>

            <p style="margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
                ¿No te llegó? Revisa en tu carpeta de correo no deseado o
                <a href="/app/login" style="color: var(--primary); font-weight: 600;">cambiar de correo</a>.
            </p>
        </div>
    </div>

@endsection
