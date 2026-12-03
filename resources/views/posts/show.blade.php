@extends('layouts.app')

@section('content')

    {{-- Torna alla lista dei post --}}
    <x-back-link :href="route('posts.index')">Torna ai post</x-back-link>

    {{-- col-lg-8 mx-auto: testo centrato e non troppo largo, più facile da leggere --}}
    <article class="card shadow-sm col-lg-8 mx-auto">

        {{-- Mostriamo solo un'immagine vera, non il placeholder.
             object-fit: contain → l'immagine si vede intera, senza tagli --}}
        @if ($post->image)
            <img
                src="{{ $post->image_url }}"
                alt="{{ $post->title }}"
                class="card-img-top bg-light"
                style="max-height: 450px; object-fit: contain;"
            >
        @endif

        <div class="card-body p-4">

            <h1 class="h2 card-title">{{ $post->title }}</h1>

            {{-- Autore e data di pubblicazione --}}
            <p class="text-muted small mb-4">
                di <strong>{{ $post->user->name }}</strong>
                · {{ $post->created_at->format('d/m/Y') }}
            </p>

            {{-- Mostra il contenuto mantenendo gli "a capo" inseriti dall'utente --}}
            <div class="card-text">
                {!! nl2br(e($post->content)) !!}
            </div>

        </div>

        {{-- Azioni: visibili solo all'autore (PostPolicy) --}}
        @canany(['update', 'delete'], $post)
            <div class="card-footer bg-white d-flex gap-2 p-3">

                @can('update', $post)
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>Modifica
                    </a>
                @endcan

                @can('delete', $post)
                    {{-- Non elimina subito: apre la finestra di conferma (Bootstrap Modal) --}}
                    <button
                        type="button"
                        class="btn btn-outline-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#deletePostModal"
                    >
                        <i class="bi bi-trash me-1"></i>Elimina
                    </button>
                @endcan

            </div>
        @endcanany

    </article>

    {{-- Finestra di conferma per l'eliminazione: solo per chi può eliminare il post --}}
    @can('delete', $post)
        <div class="modal fade" id="deletePostModal" tabindex="-1" aria-labelledby="deletePostModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h2 class="modal-title h5" id="deletePostModalLabel">Eliminare il post?</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                    </div>

                    <div class="modal-body">
                        Stai per eliminare <strong>{{ $post->title }}</strong>.
                        Questa azione non può essere annullata.
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Annulla
                        </button>

                        {{-- Il form di eliminazione vero e proprio --}}
                        <form action="{{ route('posts.destroy', $post) }}" method="POST">
                            @csrf
                            {{-- Laravel trasforma la richiesta POST in DELETE --}}
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Sì, elimina
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endcan

@endsection