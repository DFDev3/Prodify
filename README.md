# ProyectoBacked

Aplicacion Laravel orientada a un catalogo de productos, con renderizado web y estructura lista para escalar.

## Objetivo

Este proyecto implementa una base profesional para:

- gestionar productos desde base de datos,
- renderizar listado y detalle con Blade,
- mantener compatibilidad con rutas heredadas,
- validar el flujo principal mediante pruebas de feature.

## Stack

- PHP 8.1+
- Laravel 10
- MySQL o SQLite (compatible con Eloquent)
- Blade + Bootstrap 5.3 (CDN)
- Vite

## Estructura

```text
app/
    Http/
        Controllers/
            ProductController.php
    Models/
        Product.php

database/
    factories/
        ProductFactory.php
    migrations/
        2026_04_26_000000_create_products_table.php
    seeders/
        DatabaseSeeder.php
        ProductSeeder.php

resources/
    views/
        components/
            product-card.blade.php
            top-nav.blade.php
        layouts/
            app.blade.php
        products.blade.php
        details.blade.php

tests/
    Feature/
        ProductRoutesTest.php

routes/
    web.php
```

## Rutas

Rutas principales:

- `GET /` pagina inicial.
- `GET /products` listado de productos activos.
- `GET /products/create` vista borrador de alta de producto.
- `GET /products/{product}` detalle de producto con route model binding.

Rutas legacy (compatibilidad):

- `GET /productos` alias de listado.
- `GET /details/{id?}` alias de detalle (si no se envia id, usa el primer producto activo o muestra borrador).

## Instalacion

1. Clona el repositorio.
2. Instala dependencias backend:

    ```bash
    composer install
    ```

3. Instala dependencias frontend:

    ```bash
    npm install
    ```

4. Crea el entorno:

    ```bash
    cp .env.example .env
    ```

    En Windows PowerShell:

    ```powershell
    Copy-Item .env.example .env
    ```

5. Genera la key:

    ```bash
    php artisan key:generate
    ```

6. Ejecuta migraciones y seeders:

    ```bash
    php artisan migrate --seed
    ```

7. Levanta el servidor:

    ```bash
    php artisan serve
    ```

8. (Opcional) Levanta Vite:

    ```bash
    npm run dev
    ```

## Pruebas

Ejecutar todas las pruebas:

```bash
php artisan test
```

Ejecutar solo rutas de productos:

```bash
php artisan test --filter=ProductRoutesTest
```

## Convenciones aplicadas

- Controlador con metodos semanticos (`index`, `show`, `create`, `legacyDetails`).
- Vistas Blade desacopladas en layout + componentes reutilizables.
- Product domain centralizado en Eloquent (`Product`, migration, factory, seeder).
- Compatibilidad retroactiva sin sacrificar estructura de rutas moderna.
