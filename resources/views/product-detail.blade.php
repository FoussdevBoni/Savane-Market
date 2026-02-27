@extends('layouts.app')

@section('title', $product->name . ' - Savane Market')
@section('description', Str::limit($product->description, 160))

@section('content')
<!-- Fil d'Ariane -->
<section class="bg-gray-50 py-4">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-amber-600">Accueil</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop') }}" class="hover:text-amber-600">Boutique</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-amber-600">
                {{ $product->category->name }}
            </a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $product->name }}</span>
        </div>
    </div>
</section>

<!-- Détail produit -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <!-- Images -->
            <div>
                <div class="bg-gray-100 rounded-lg overflow-hidden mb-4">
                    <img src="{{ $product->image }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-auto">
                </div>
                
                <!-- Miniatures (si plusieurs images) -->
                @if($product->images && is_array($product->images) && count($product->images) > 1)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->images as $image)
                            <div class="bg-gray-100 rounded-lg overflow-hidden cursor-pointer border-2 hover:border-amber-600">
                                <img src="{{ $image }}" alt="" class="w-full h-20 object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Infos produit -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                
                <!-- Catégorie et note -->
                <div class="flex items-center mb-4">
                    <span class="bg-amber-100 text-amber-800 text-xs px-2 py-1 rounded">
                        {{ $product->category->name }}
                    </span>
                    <div class="flex items-center ml-4">
                        <div class="flex text-yellow-400">
                            ★★★★☆
                        </div>
                        <span class="text-sm text-gray-500 ml-2">(0 avis)</span>
                    </div>
                </div>
                
                <!-- Prix -->
                <div class="mb-6">
                    @if($product->discount > 0)
                        <div class="flex items-center">
                            <span class="text-3xl font-bold text-gray-900">
                                {{ number_format($product->discounted_price, 0, ',', ' ') }} FCFA
                            </span>
                            <span class="text-lg text-gray-400 line-through ml-3">
                                {{ number_format($product->price, 0, ',', ' ') }} FCFA
                            </span>
                            <span class="ml-3 bg-red-500 text-white text-sm px-2 py-1 rounded">
                                -{{ $product->discount }}%
                            </span>
                        </div>
                    @else
                        <span class="text-3xl font-bold text-gray-900">
                            {{ number_format($product->price, 0, ',', ' ') }} FCFA
                        </span>
                    @endif
                </div>
                
                <!-- Stock -->
                <div class="mb-6">
                    @if($product->stock > 0)
                        <span class="text-green-600 text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            En stock ({{ $product->stock }} disponibles)
                        </span>
                    @else
                        <span class="text-red-600 text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Rupture de stock
                        </span>
                    @endif
                </div>
                
                <!-- Description -->
                <div class="mb-8">
                    <h2 class="text-lg font-semibold mb-2">Description</h2>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $product->description }}
                    </p>
                </div>
                
                <!-- Actions -->
                <div class="flex gap-4">
                    <div class="flex border rounded-lg">
                        <button class="px-4 py-2 hover:bg-gray-100">-</button>
                        <input type="number" value="1" min="1" max="{{ $product->stock }}" 
                               class="w-16 text-center border-x">
                        <button class="px-4 py-2 hover:bg-gray-100">+</button>
                    </div>
                    
                  <button onclick="addToCart({{ $product->id }}, document.getElementById('quantity').value)" 
        class="flex-1 bg-amber-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-700 transition">
    Ajouter au panier
</button>
                    
                    <button class="p-3 border rounded-lg hover:bg-gray-50">
                        <svg class="w-6 h-6 text-gray-400 hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Produits similaires -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Vous aimerez aussi</h2>
        
        @if(isset($similarProducts) && $similarProducts->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($similarProducts as $similar)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                        <div class="relative overflow-hidden aspect-square">
                            <a href="{{ route('product.show', $similar->slug) }}">
                                <img src="{{ $similar->image }}" 
                                     alt="{{ $similar->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                            </a>
                            @if($similar->discount > 0)
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                                    -{{ $similar->discount }}%
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-2">
                                <a href="{{ route('product.show', $similar->slug) }}" class="hover:text-amber-600">
                                    {{ $similar->name }}
                                </a>
                            </h3>
                            @if($similar->discount > 0)
                                <div class="flex items-center">
                                    <span class="text-lg font-bold text-gray-900">{{ number_format($similar->discounted_price, 0, ',', ' ') }} FCFA</span>
                                    <span class="text-sm text-gray-400 line-through ml-2">{{ number_format($similar->price, 0, ',', ' ') }} FCFA</span>
                                </div>
                            @else
                                <span class="text-lg font-bold text-gray-900">{{ number_format($similar->price, 0, ',', ' ') }} FCFA</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center">Aucun produit similaire pour le moment.</p>
        @endif
    </div>
</section>
@endsection