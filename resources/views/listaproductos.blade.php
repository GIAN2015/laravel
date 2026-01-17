@extends('layouts.app')
@section('title', 'Lista de productos')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">Lista de productos</h1>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary btn-sm" href="/">Dashboard</a>
      <a class="btn btn-primary btn-sm" href="/formulario">+ Crear</a>
    </div>
  </div>

  {{-- FILTROS --}}
  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <form method="GET" action="{{ route('product.lista') }}" class="row g-2 align-items-end">

        <div class="col-md-4">
          <label class="form-label">Buscar</label>
          <input type="text" name="q" class="form-control" placeholder="Nombre..."
                 value="{{ $q ?? '' }}">
        </div>

        <div class="col-md-3">
          <label class="form-label">Categoría</label>
          <select name="cat" class="form-select">
            <option value="">Todas</option>
            @foreach ($categories as $c)
              <option value="{{ $c }}" {{ ($cat ?? '') == $c ? 'selected' : '' }}>
                {{ $c }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label">Precio min</label>
          <input type="number" step="0.01" name="min" class="form-control"
                 value="{{ $min ?? '' }}">
        </div>

        <div class="col-md-2">
          <label class="form-label">Precio max</label>
          <input type="number" step="0.01" name="max" class="form-control"
                 value="{{ $max ?? '' }}">
        </div>

        <div class="col-md-1 d-grid">
          <button type="submit" class="btn btn-dark">OK</button>
        </div>

        <div class="col-12">
          <a class="btn btn-link p-0" href="{{ route('product.lista') }}">Limpiar filtros</a>
        </div>
      </form>
    </div>
  </div>

  {{-- TABLA --}}
  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0 align-middle">
          <thead class="table-dark">
            <tr>
              <th style="width: 70px;">ID</th>
              <th>Nombre</th>
              <th>Descripción</th>
              <th style="width: 110px;">Precio</th>
              <th style="width: 90px;">Stock</th>
              <th style="width: 140px;">Categoría</th>
              <th style="width: 140px;" class="text-end">Acción</th>
            </tr>
          </thead>

          <tbody>
            @forelse ($post as $product)
              <tr>
                <td class="fw-semibold">#{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td class="text-muted">{{ $product->description }}</td>
                <td>S/ {{ number_format((float)$product->price, 2) }}</td>
                <td>
                  <span class="badge {{ $product->stock > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                    {{ $product->stock }}
                  </span>
                </td>
                <td>
                  <span class="badge text-bg-secondary">{{ $product->category ?? '-' }}</span>
                </td>
                <td class="text-end">
                  <a class="btn btn-outline-primary btn-sm"
                     href="{{ url('/formularioproducto/' . $product->id) }}">
                    Ver
                  </a>
                  <a class="btn btn-outline-warning btn-sm"
                     href="{{ route('post.editar', $product->id) }}">
                    Editar
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="p-4 text-center text-muted">
                  No hay productos con esos filtros.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- PAGINACIÓN (si la activas) --}}
  {{-- <div class="mt-3">
    {{ $post->links() }}
  </div> --}}
@endsection
