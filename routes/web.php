<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;


// Page d'accueil
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// Pages statiques
Route::controller(PageController::class)->group(function () {
    Route::get('/a-propos', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/cgv', 'cgv')->name('cgv');
    Route::get('/mentions-legales', 'legal')->name('legal');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/livraison', 'delivery')->name('delivery');
    Route::get('/retours', 'returns')->name('returns');
});

// Boutique et catégories
Route::get('/boutique', [ShopController::class, 'index'])->name('shop');
Route::get('/boutique/categorie/{slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/produit/{slug}', [ShopController::class, 'show'])->name('product.show');



Route::view('/categories', 'categories')->name('categories');

// Panier
Route::get('/panier', [CartController::class, 'index'])->name('cart');
Route::post('/panier/ajouter', [CartController::class, 'add'])->name('cart.add');
Route::post('/panier/modifier', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/supprimer/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/panier/vider', [CartController::class, 'clear'])->name('cart.clear');

// Checkout (à créer)
Route::get('/commande', function() {
    return view('checkout');
})->name('checkout');

// Routes d'authentification SIMPLES (sans Breeze)
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::post('/logout', function () {
    // Logique de déconnexion
    return redirect('/');
})->name('logout');