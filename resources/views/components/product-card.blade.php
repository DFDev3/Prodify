@props(['product'])

<article class="card h-100 shadow-sm border-0">
    <img
        src="{{ asset($product->image_path) }}"
        class="card-img-top"
        alt="Imagen de {{ $product->name }}"
        style="height: 220px; object-fit: cover;"
    >
    <div class="card-body d-flex flex-column">
        <h2 class="h5 card-title">{{ $product->name }}</h2>
        <p class="card-text text-secondary flex-grow-1">{{ $product->description }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <strong>${{ number_format((float) $product->price, 0, ',', '.') }}</strong>
            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary">
                Ver detalle
            </a>
        </div>
    </div>
</article>