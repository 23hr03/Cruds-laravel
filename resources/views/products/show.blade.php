@extends('layout')

@section('content')
    <h1>Detalles del Producto</h1>

    <p><strong>ID:</strong> {{ $product->id }}</p>
    <p><strong>Nombre:</strong> {{ $product->name }}</p>
    <p><strong>Descripción:</strong> {{ $product->description }}</p>
    <p><strong>Precio:</strong> ${{ $product->price }}</p>

    <a href="{{ route('products.index') }}">Volver a la lista</a>
@endsection
