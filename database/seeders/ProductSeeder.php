<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les catégories
        $mode = Category::where('slug', 'mode')->first();
        $artisanat = Category::where('slug', 'artisanat')->first();
        $gastronomie = Category::where('slug', 'gastronomie')->first();
        $bijoux = Category::where('slug', 'bijoux')->first();
        $decoration = Category::where('slug', 'decoration')->first();
        $instruments = Category::where('slug', 'instruments')->first();

        $products = [
            // Mode
            [
                'name' => 'Boubou brodé',
                'description' => 'Magnifique boubou traditionnel avec broderies faites main',
                'price' => 75000,
                'category_id' => $mode->id,
                'image' => 'https://images.unsplash.com/photo-1584302179602-e4c3d3fd629d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 5
            ],
            [
                'name' => 'Pagne tissé',
                'description' => 'Pagne traditionnel tissé à la main',
                'price' => 25000,
                'category_id' => $mode->id,
                'image' => 'https://images.unsplash.com/photo-1597047084897-51e81819a499?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 10
            ],
            
            // Artisanat
            [
                'name' => 'Masque traditionnel',
                'description' => 'Masque sculpté à la main en bois d\'ébène',
                'price' => 45000,
                'category_id' => $artisanat->id,
                'image' => 'https://images.unsplash.com/photo-1612441804230-118bd1564704?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 3
            ],
            [
                'name' => 'Statue en bois',
                'description' => 'Statue représentant une figure ancestrale',
                'price' => 125000,
                'category_id' => $artisanat->id,
                'image' => 'https://images.unsplash.com/photo-1612196808214-b2027f5b06d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 2
            ],
            
            // Gastronomie
            [
                'name' => 'Coffret épices',
                'description' => 'Assortiment d\'épices africaines : poivre, gingembre, piment',
                'price' => 15000,
                'discount' => 20,
                'category_id' => $gastronomie->id,
                'image' => 'https://images.unsplash.com/photo-1615485925760-2eae6cb83824?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 15
            ],
            
            // Bijoux
            [
                'name' => 'Collier perles',
                'description' => 'Collier en perles de couleur fait main',
                'price' => 35000,
                'category_id' => $bijoux->id,
                'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 8
            ],
            
            // Décoration
            [
                'name' => 'Tenture murale',
                'description' => 'Tenture en tissu wax avec motifs traditionnels',
                'price' => 65000,
                'category_id' => $decoration->id,
                'image' => 'https://images.unsplash.com/photo-1524098299036-7edb1fcec9c9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 4
            ],
            
            // Instruments
            [
                'name' => 'Djembé',
                'description' => 'Djembé traditionnel en bois et peau de chèvre',
                'price' => 85000,
                'category_id' => $instruments->id,
                'image' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80',
                'stock' => 3
            ],
        ];

        foreach ($products as $productData) {
            Product::create([
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'discount' => $productData['discount'] ?? 0,
                'category_id' => $productData['category_id'],
                'images' => [$productData['image']], // Laisse Eloquent gérer le cast                'images' => json_encode([$productData['image']]), // tableau d'images
                'stock' => $productData['stock'],
                'is_active' => true,
            ]);
        }
    }
}