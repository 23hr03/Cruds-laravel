@extends('layout')

@section('title','Productos')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h1>Productos</h1>
  <a href="{{ route('products.create') }}" class="btn btn-primary">Nuevo producto</a>
</div>

<table class="table table-striped">
  <thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Acciones</th></tr></thead>
  <tbody>
    @foreach($products as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ number_format($p->price,2) }}</td>
        <td>
          <a href="{{ route('products.show', $p) }}" class="btn btn-sm btn-info">Ver</a>
          <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">Editar</a>
          <form action="{{ route('products.destroy', $p) }}" method="POST" style="display:inline-block">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Borrar</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $products->links() }}
@endsection
