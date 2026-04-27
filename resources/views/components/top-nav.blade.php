<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">ProyectoBacked</a>
        <div class="d-flex gap-2">
            {{ $slot }}
        </div>
    </div>
</nav>