@extends('layout')
@section('title','Nuevo Producto')
@section('content')
<h1>Nuevo Producto</h1>

@if($errors->any())
  <div class="alert alert-danger">
    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

<form action="{{ route('products.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input name="name" value="{{ old('name') }}" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" step="0.01" name="price" value="{{ old('price',0) }}" class="form-control" required>
  </div>
  <button class="btn btn-success">Guardar</button>
  <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver</a>
</form>
@endsection
