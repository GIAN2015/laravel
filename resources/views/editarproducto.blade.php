@extends('layouts.app')
@section('title', 'Editar Producto')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold mb-0">Editar Producto #{{ $post->id }}</h1>
        <a class="btn btn-outline-secondary btn-sm" href="/lista">Volver a lista</a>
      </div>

      <div class="card shadow-sm">
        <div class="card-body">

          <form action="{{ route('post.patch', $post->id) }}" method="POST">
            @csrf   
            @method('PATCH')

            <div class="mb-3">
              <label class="form-label" for="name">Nombre</label>
              <input class="form-control" type="text" id="name" name="name"
                     value="{{ old('name', $post->name) }}" required>
            </div>

            <div class="mb-3">
              <label class="form-label" for="description">Descripción</label>
              <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $post->description) }}</textarea>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label" for="price">Precio</label>
                <input class="form-control" type="number" id="price" name="price" step="0.01"
                       value="{{ old('price', $post->price) }}" required>
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label" for="stock">Stock</label>
                <input class="form-control" type="number" id="stock" name="stock"
                       value="{{ old('stock', $post->stock) }}" required>
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label" for="category">Categoría</label>
                <select class="form-select" id="category" name="category" required>
                  @php
                    $cats = ['electronica' => 'Electrónica', 'ropa' => 'Ropa', 'hogar' => 'Hogar', 'juguetes' => 'Juguetes'];
                  @endphp
                  @foreach($cats as $k => $label)
                    <option value="{{ $k }}" {{ old('category', $post->category) == $k ? 'selected' : '' }}>
                      {{ $label }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="d-flex gap-2">
              <button class="btn btn-primary" type="submit">Actualizar</button>
              <a class="btn btn-light" href="{{ route('post.producto', $post->id) }}">Cancelar</a>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
@endsection
