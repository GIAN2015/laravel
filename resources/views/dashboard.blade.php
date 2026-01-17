@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h3 fw-bold mb-2">Bienvenido al Dashboard</h1>
          <p class="text-muted mb-4">Administra tus productos desde aquí.</p>

          <div class="d-flex gap-2">
            <a href="/formulario" class="btn btn-primary">Crear Producto</a>
            <a href="/lista" class="btn btn-outline-secondary">Ver Lista</a>
          </div>
        </div>
      </div>

      <div class="mt-3 text-center text-muted small">
        Hecho con Laravel + Blade 😎
      </div>

    </div>
  </div>
@endsection
