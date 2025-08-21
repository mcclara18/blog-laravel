@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold">Blog List</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle"></i> + Adicionar Post
        </a>
    </div>

    @forelse($posts as $post)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                @if($post->image)
                    {{-- A imagem que você fez upload, estilizada --}}
                    <img src="{{ asset('images/' . $post->image) }}" class="img-fluid rounded-start mb-3" alt="Imagem do Post" style="max-height: 200px; object-fit: cover;">
                @endif
                <h2 class="card-title h4">{{ $post->title }}</h2>
                <p class="card-text text-muted">{{ $post->description }}</p>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-dark btn-sm">Editar</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta postagem?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-dark btn-sm">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center" role="alert">
            <h4 class="alert-heading">Nenhum post encontrado.</h4>
            <p>Comece a criar seu conteúdo agora mesmo!</p>
            <a href="{{ route('posts.create') }}" class="btn btn-info mt-2">Crie um agora!</a>
        </div>
    @endforelse
</div>
@endsection
