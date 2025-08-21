@extends('layouts.app')

@section('content')
<div class="container">
    <h1></h1>
    <hr>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $post->title }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descrição</label>
            <textarea name="description" id="description" rows="5" class="form-control" required>{{ $post->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Imagem</label>
            <input type="file" name="image" id="image" class="form-control">
            @if($post->image)
                <small class="form-text text-muted mt-2">Imagem atual:</small>
                <br>
                <img src="{{ asset('images/' . $post->image) }}" class="img-fluid rounded-start mt-2" alt="Imagem do Post" style="max-height: 150px; object-fit: cover;">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
