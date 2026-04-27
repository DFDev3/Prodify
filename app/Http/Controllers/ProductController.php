<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products', [
            'products' => $products,
        ]);
    }

    public function show(Product $product): View
    {
        return view('details', [
            'product' => $product,
            'isDraft' => false,
        ]);
    }

    public function legacyDetails(?int $id = null): View
    {
        if ($id !== null) {
            $product = Product::query()
                ->where('is_active', true)
                ->findOrFail($id);

            return view('details', [
                'product' => $product,
                'isDraft' => false,
            ]);
        }

        $product = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->first();

        if ($product === null) {
            return view('details', [
                'product' => $this->draftProduct(),
                'isDraft' => true,
            ]);
        }

        return view('details', [
            'product' => $product,
            'isDraft' => false,
        ]);
    }

    public function create(): View
    {
        return view('details', [
            'product' => $this->draftProduct(),
            'isDraft' => true,
        ]);
    }

    private function draftProduct(): Product
    {
        return new Product([
            'name' => 'Nuevo producto',
            'description' => 'Completa el formulario para registrar un nuevo producto.',
            'price' => 0,
            'image_path' => 'img/producto1.png',
            'is_active' => true,
        ]);
    }
}
