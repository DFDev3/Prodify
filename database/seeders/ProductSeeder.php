<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Orion X',
                'description' => 'Equipo de alto rendimiento para desarrollo, diseno y multitarea.',
                'price' => 1299,
                'image_path' => 'img/producto1.png',
                'is_active' => true,
            ],
            [
                'name' => 'Monitor UltraWide 34',
                'description' => 'Pantalla panoramica ideal para productividad y trabajo con multiples ventanas.',
                'price' => 699,
                'image_path' => 'img/producto1.png',
                'is_active' => true,
            ],
            [
                'name' => 'Teclado Mecanico Pro',
                'description' => 'Switches tactiles con estructura robusta para largas sesiones de uso.',
                'price' => 149,
                'image_path' => 'img/producto1.png',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}