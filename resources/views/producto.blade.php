@extends('layouts.app')
@section('title', 'Detalle del producto')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h1 class="h4 fw-bold mb-0">Detalle del Producto</h1>
      <div class="text-muted small">Producto #{{ $post->id }}</div>
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary btn-sm" href="/lista">Volver a lista</a>
      <a class="btn btn-primary btn-sm" href="/formulario">+ Crear</a>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="text-muted small">Nombre</div>
          <div class="fw-semibold">{{ $post->name }}</div>
        </div>

        <div class="col-md-6">
          <div class="text-muted small">Categoría</div>
          <span class="badge text-bg-secondary">{{ $post->category ?? '-' }}</span>
        </div>

        <div class="col-12">
          <div class="text-muted small">Descripción</div>
          <div class="fw-normal">{{ $post->description }}</div>
        </div>

        <div class="col-md-4">
          <div class="text-muted small">Precio</div>
          <div class="fw-semibold">S/ {{ number_format((float)$post->price, 2) }}</div>
        </div>

        <div class="col-md-4">
          <div class="text-muted small">Stock</div>
          <span class="badge {{ $post->stock > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
            {{ $post->stock }}
          </span>
        </div>

        <div class="col-md-4">
          <div class="text-muted small">ID</div>
          <div class="fw-semibold">#{{ $post->id }}</div>
        </div>
      </div>

      <hr class="my-4">

      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-warning"
           href="{{ route('post.editar', $post->id) }}">
          Editar
        </a>

        <form action="{{ route('post.destroy', $post->id) }}" method="POST"
              onsubmit="return confirm('¿Seguro que deseas eliminar este producto?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>

        <a class="btn btn-light" href="/lista">Cancelar</a>
      </div>
    </div>
  </div>
@endsection
