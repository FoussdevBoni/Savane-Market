<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mode',
                'description' => 'Vêtements, accessoires et chaussures traditionnels et modernes',
                'image' => 'https://images.unsplash.com/photo-1597047084897-51e81819a499?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80'
            ],
            [
                'name' => 'Artisanat',
                'description' => 'Sculptures, masques, poteries et objets d\'art',
                'image' => 'https://images.unsplash.com/photo-1612196808214-b2027f5b06d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80'
            ],
            [
                'name' => 'Gastronomie',
                'description' => 'Épices, thés, cafés et produits locaux',
                'image' => 'https://images.unsplash.com/photo-1615485925760-2eae6cb83824?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80'
            ],
            [
                'name' => 'Bijoux',
                'description' => 'Colliers, bracelets, boucles d\'oreilles faits main',
                'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80'
            ],
            [
                'name' => 'Décoration',
                'description' => 'Tentures, coussins, objets déco pour la maison',
                'image' => 'https://images.unsplash.com/photo-1524098299036-7edb1fcec9c9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80'
            ],
            [
                'name' => 'Instruments',
                'description' => 'Djembés, koras, balafons et autres instruments',
                'image' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80'
            ],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'image' => $cat['image'], // ✅ Les vraies images
            ]);
        }
    }
}