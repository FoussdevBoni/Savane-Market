<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Affiche la boutique avec tous les produits
     */
    public function index()
    {
        // Récupérer les produits actifs avec leur catégorie
        $products = Product::where('is_active', true)
                    ->with('category')
                    ->paginate(12);
        
        // Récupérer toutes les catégories avec le nombre de produits
        $categories = Category::withCount('products')->get();
        
        return view('shop', compact('products', 'categories'));
    }
    
    /**
     * Affiche les produits d'une catégorie spécifique
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $products = Product::where('category_id', $category->id)
                    ->where('is_active', true)
                    ->with('category')
                    ->paginate(12);
        
        $categories = Category::withCount('products')->get();
        
        return view('shop', compact('products', 'categories', 'category'));
    }
    
    /**
     * Affiche le détail d'un produit
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
                   ->where('is_active', true)
                   ->with('category')
                   ->firstOrFail();
        
        // Produits similaires (même catégorie, sauf le produit actuel)
        $similarProducts = Product::where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->where('is_active', true)
                          ->inRandomOrder()
                          ->limit(4)
                          ->get();
        
        return view('product-detail', compact('product', 'similarProducts'));
    }
}