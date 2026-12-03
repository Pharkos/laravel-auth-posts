<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

{{-- La partial eredita già le variabili della pagina ($pageTitle, $metaDescription) --}}
@include('partials.head')

{{-- d-flex flex-column min-vh-100: il footer resta in fondo anche nelle pagine corte --}}
<body class="d-flex flex-column min-vh-100 bg-light">

    {{-- Barra di navigazione --}}
    @include('partials.menu')

    {{-- Contenuto principale della pagina --}}
    <main class="container py-4 flex-grow-1">

        {{-- Messaggi flash (successo, errore...) --}}
        @include('partials.messages')

        @yield('content')

    </main>

       {{-- Footer: autore a sinistra, progetto e link GitHub a destra --}}
    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">

            <span>
                &copy; {{ date('Y') }} <strong class="text-dark">Vakhtang Pharkosadze</strong>
            </span>

            <span class="d-flex align-items-center gap-3">
                Laravel Auth &amp; Posts
                {{-- rel="noopener": la nuova scheda non può controllare questa pagina --}}
                <a href="https://github.com/Pharkos/laravel-auth-posts"
                   class="link-secondary fs-5"
                   target="_blank" rel="noopener"
                   aria-label="Codice del progetto su GitHub">
                    <i class="bi bi-github"></i>
                </a>
            </span>

        </div>
    </footer>

</body>

</html>