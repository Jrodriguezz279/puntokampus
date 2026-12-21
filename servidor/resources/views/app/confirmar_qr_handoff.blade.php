@extends('app.layout')

@section('titulo', "Abriendo pedido #{$codigo} — PuntoKampus")

@section('content')
<div style="max-width: 440px; margin: 2rem auto;">
    <div class="card" style="text-align: center; padding: 2rem 1.5rem;">
        <img src="/images/nutria_corriendo.png" alt="Abriendo en PuntoKampus" width="96" height="96" style="object-fit: contain; margin: 0 auto 0.85rem; display: block;">

        <h1 style="font-size: 1.2rem; font-weight: 800; color: var(--texto-principal); margin: 0;">
            Abriendo pedido #{{ $codigo }}
        </h1>
        <p style="font-size: 0.88rem; color: var(--texto-secundario); margin: 0.5rem 0 1.4rem; line-height: 1.45;">
            Si tienes instalada la app de PuntoKampus se abrirá automáticamente. Si no, continuarás en la web.
        </p>

        <div style="display: flex; flex-direction: column; gap: 0.65rem;">
            <a id="pkOpenAppBtn" href="{{ $intentUrl }}" class="btn btn-primary" style="width: 100%; border-radius: 9999px;">
                <x-pk-icon name="store" size="17" />
                <span>Abrir en la app PuntoKampus</span>
            </a>

            <a id="pkContinueWebBtn" href="{{ $webFallbackUrl }}" class="btn btn-secondary" style="width: 100%; border-radius: 9999px;">
                <span>Continuar en la página web</span>
                <x-pk-icon name="arrow-right" size="16" />
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const intentUrl = @json($intentUrl);
        const webFallbackUrl = @json($webFallbackUrl);

        // Intentar abrir la app Android directamente (Chrome usa S.browser_fallback_url si no está instalada).
        try {
            window.location.replace(intentUrl);
        } catch (e) {}

        // Respaldo: si el navegador bloqueó el intent automático sin toque del usuario, pasar a la web tras 1.4 s.
        setTimeout(function () {
            if (document.visibilityState === 'visible') {
                window.location.replace(webFallbackUrl);
            }
        }, 1400);
    })();
</script>
@endsection
