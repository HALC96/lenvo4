<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ShopSeeder extends Seeder
{
    public function run()
    {
        // Créer les dossiers de stockage si ils n'existent pas
        Storage::makeDirectory('public/categories');
        Storage::makeDirectory('public/products');

        // Créer les catégories avec des produits
        Category::factory()
            ->count(5)
            ->has(Product::factory()->count(10))
            ->create();
    }
}