@extends('layouts.app')

@php($draft = $isDraft ?? false)

@section('title', $draft ? 'Crear producto' : 'Detalle de producto')

@section('navActions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('products.index') }}">Volver al catalogo</a>
@endsection

@section('content')
    <header class="mb-4">
        <h1 class="h3 mb-1">{{ $draft ? 'Crear producto' : 'Detalle del producto' }}</h1>
        <p class="text-secondary mb-0">
            {{ $draft ? 'Vista preliminar del registro de producto.' : 'Informacion general del producto seleccionado.' }}
        </p>
    </header>

    <div class="row g-4 align-items-start">
        <div class="col-12 col-lg-7">
            <img
                src="{{ asset($product->image_path) }}"
                class="img-fluid rounded shadow-sm w-100"
                alt="Imagen de {{ $product->name }}"
                style="max-height: 460px; object-fit: cover;"
            >
        </div>
        <div class="col-12 col-lg-5">
            <section class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h4">{{ $product->name }}</h2>
                    <p class="text-secondary">{{ $product->description ?: 'Sin descripcion disponible.' }}</p>
                    <p class="h5 mb-4">${{ number_format((float) $product->price, 0, ',', '.') }}</p>

                    @if($draft)
                        <button class="btn btn-primary w-100" type="button" disabled>Guardar producto (pendiente)</button>
                    @else
                        <button class="btn btn-primary w-100" type="button">Anadir al carrito</button>
                    @endif
                </div>
            </section>
        </div>
    </div>
@endsection