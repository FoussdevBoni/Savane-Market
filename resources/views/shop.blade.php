@extends('layouts.app')

@section('title', isset($category) ? $category->name . ' - Savane Market' : 'Boutique - Savane Market')
@section('description', 'Découvrez tous nos produits africains authentiques')

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                @if(isset($category))
                    {{ $category->name }}
                @else
                    Notre Boutique
                @endif
            </h1>
            <p class="text-xl text-gray-600">
                @if(isset($category))
                    {{ $category->description }}
                @else
                    Découvrez notre sélection de produits authentiques
                @endif
            </p>
        </div>
    </div>
</section>

<!-- Filtres et tri -->
<section class="py-8 bg-white border-b">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <!-- Filtres catégories -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('shop') }}" 
                   class="px-4 py-2 {{ !isset($category) ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} rounded-full text-sm">
                    Tous
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('shop.category', $cat->slug) }}" 
                       class="px-4 py-2 {{ isset($category) && $category->id == $cat->id ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} rounded-full text-sm">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
            
            <!-- Tri -->
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Trier par :</label>
                <select class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-amber-600 focus:border-transparent">
                    <option>Pertinence</option>
                    <option>Prix croissant</option>
                    <option>Prix décroissant</option>
                    <option>Nouveautés</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Grille produits -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                        <div class="relative overflow-hidden aspect-square">
                            <a href="{{ route('product.show', $product->slug) }}">
                                <img src="{{ $product->image }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                            </a>
                            @if($product->discount > 0)
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                                    -{{ $product->discount }}%
                                </span>
                            @endif
                            <button class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="p-4">
                            <div class="text-sm text-amber-600 mb-1">{{ $product->category->name }}</div>
                            <h3 class="font-semibold text-gray-900 mb-2">
                                <a href="{{ route('product.show', $product->slug) }}" class="hover:text-amber-600">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <div class="flex items-center mb-2">
                                <div class="flex text-yellow-400">
                                    ★★★★☆
                                </div>
                                <span class="text-sm text-gray-500 ml-2">(0)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                @if($product->discount > 0)
                                    <div>
                                        <span class="text-xl font-bold text-gray-900">{{ number_format($product->discounted_price, 0, ',', ' ') }} FCFA</span>
                                        <span class="text-sm text-gray-400 line-through ml-2">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                                    </div>
                                @else
                                    <span class="text-xl font-bold text-gray-900">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                                @endif
                                <button onclick="addToCart({{ $product->id }}, 1)"  class="px-3 py-1 bg-amber-600 text-white rounded hover:bg-amber-700 transition text-sm">
                                    Ajouter
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500">Aucun produit trouvé dans cette catégorie.</p>
            </div>
        @endif
    </div>
</section>
@endsection