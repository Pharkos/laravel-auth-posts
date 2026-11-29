@extends('layouts.app')

@section('content')

    {{-- Torna alla dashboard del profilo --}}
    <x-back-link :href="route('profile')">Torna al profilo</x-back-link>

    {{-- Intestazione: titolo + pulsante "Nuovo post" --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 mb-0">I miei post</h1>

        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            + Nuovo post
        </a>
    </div>

    @if ($posts->isEmpty())

        <div class="alert alert-light border text-center">
            Non hai ancora creato nessun post.
            <a href="{{ route('posts.create') }}">Scrivi il primo!</a>
        </div>

    @else

        {{-- Stessa griglia e stessa card della lista dei post (componente riutilizzato) --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($posts as $post)
                <div class="col">
                    <x-post-card :post="$post" />
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>

    @endif

@endsection