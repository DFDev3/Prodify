<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_returns_success_and_lists_products(): void
    {
        $product = Product::factory()->create([
            'name' => 'Producto Demo',
        ]);

        $response = $this->get(route('products.index'));

        $response
            ->assertOk()
            ->assertViewIs('products')
            ->assertSeeText($product->name);
    }

    public function test_products_show_returns_success(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route('products.show', $product));

        $response
            ->assertOk()
            ->assertViewIs('details')
            ->assertSeeText($product->name);
    }

    public function test_products_create_returns_draft_view(): void
    {
        $response = $this->get(route('products.create'));

        $response
            ->assertOk()
            ->assertViewIs('details')
            ->assertSeeText('Guardar producto (pendiente)');
    }

    public function test_legacy_routes_are_still_available(): void
    {
        $product = Product::factory()->create();

        $this->get('/productos')->assertOk();
        $this->get('/details')->assertOk();
        $this->get('/details/'.$product->id)->assertOk()->assertSeeText($product->name);
    }
}