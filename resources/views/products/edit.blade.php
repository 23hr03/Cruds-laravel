@extends('layout')

@section('content')
    <h1>Editar Producto</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre:</label>
        <input type="text" name="name" value="{{ $product->name }}" required>
        <br>

        <label for="description">Descripción:</label>
        <textarea name="description" required>{{ $product->description }}</textarea>
        <br>

        <label for="price">Precio:</label>
        <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
        <br>

        <button type="submit">Actualizar</button>
    </form>

    <a href="{{ route('products.index') }}">Volver a la lista</a>
@endsection
