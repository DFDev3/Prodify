@extends('layouts.app')

@section('title', 'Catalogo de productos')

@section('navActions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('home') }}">Inicio</a>
    <a class="btn btn-primary btn-sm" href="{{ route('products.create') }}">Nuevo producto</a>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Catalogo</h1>
        <span class="text-secondary">{{ $products->count() }} productos</span>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-12 col-md-6 col-lg-4">
                <x-product-card :product="$product" />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0" role="alert">
                    No hay productos cargados. Ejecuta migraciones y seeders para poblar el catalogo.
                </div>
            </div>
        @endforelse
    </div>
@endsection