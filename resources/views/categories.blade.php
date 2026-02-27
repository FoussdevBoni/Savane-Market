@extends('layouts.app')

@section('title', 'Catégories - Savane Market')
@section('description', 'Explorez toutes nos catégories de produits africains : mode, artisanat, gastronomie, bijoux, décoration et bien plus.')

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Nos Catégories</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Découvrez toute la richesse de l'artisanat africain à travers nos catégories
        </p>
    </div>
</section>

<!-- Categories Grid -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Catégories principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Mode -->
            <a href="#" class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1597047084897-51e81819a499?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Mode africaine" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-1">Mode</h2>
                            <p class="text-sm text-gray-200">Vêtements, accessoires, chaussures</p>
                        </div>
                        <span class="bg-amber-600 rounded-full px-3 py-1 text-sm">24 produits</span>
                    </div>
                </div>
            </a>

            <!-- Artisanat -->
            <a href="#" class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1612196808214-b2027f5b06d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Artisanat africain" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-1">Artisanat</h2>
                            <p class="text-sm text-gray-200">Sculptures, masques, paniers</p>
                        </div>
                        <span class="bg-amber-600 rounded-full px-3 py-1 text-sm">18 produits</span>
                    </div>
                </div>
            </a>

            <!-- Gastronomie -->
            <a href="#" class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1615485925760-2eae6cb83824?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Gastronomie africaine" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-1">Gastronomie</h2>
                            <p class="text-sm text-gray-200">Épices, thés, produits locaux</p>
                        </div>
                        <span class="bg-amber-600 rounded-full px-3 py-1 text-sm">15 produits</span>
                    </div>
                </div>
            </a>

            <!-- Bijoux -->
            <a href="#" class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Bijoux africains" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-1">Bijoux</h2>
                            <p class="text-sm text-gray-200">Colliers, bracelets, boucles d'oreilles</p>
                        </div>
                        <span class="bg-amber-600 rounded-full px-3 py-1 text-sm">22 produits</span>
                    </div>
                </div>
            </a>

            <!-- Décoration -->
            <a href="#" class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1524098299036-7edb1fcec9c9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Décoration africaine" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-1">Décoration</h2>
                            <p class="text-sm text-gray-200">Tentures, coussins, objets déco</p>
                        </div>
                        <span class="bg-amber-600 rounded-full px-3 py-1 text-sm">12 produits</span>
                    </div>
                </div>
            </a>

            <!-- Instruments de musique -->
            <a href="#" class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Instruments de musique africains" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-1">Instruments</h2>
                            <p class="text-sm text-gray-200">Djembés, koras, balafons</p>
                        </div>
                        <span class="bg-amber-600 rounded-full px-3 py-1 text-sm">9 produits</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Sous-catégories populaires -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Sous-catégories populaires</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">👕</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Boubous</span>
                </a>
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">🪘</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Djembés</span>
                </a>
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">🧣</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Pagnes</span>
                </a>
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">🪔</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Encens</span>
                </a>
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">💍</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Bijoux en or</span>
                </a>
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">🧺</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Paniers tressés</span>
                </a>
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">🌶️</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Épices</span>
                </a>
                <a href="#" class="bg-gray-50 p-4 rounded-lg text-center hover:bg-amber-50 transition group">
                    <span class="text-3xl mb-2 block">🎭</span>
                    <span class="font-medium text-gray-700 group-hover:text-amber-600">Masques</span>
                </a>
            </div>
        </div>

        <!-- Catégories par pays -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Artisans par pays</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <a href="#" class="border rounded-lg p-3 text-center hover:border-amber-600 hover:bg-amber-50 transition">
                    <span class="block text-2xl mb-1">🇨🇮</span>
                    <span class="text-sm font-medium">Côte d'Ivoire</span>
                </a>
                <a href="#" class="border rounded-lg p-3 text-center hover:border-amber-600 hover:bg-amber-50 transition">
                    <span class="block text-2xl mb-1">🇸🇳</span>
                    <span class="text-sm font-medium">Sénégal</span>
                </a>
                <a href="#" class="border rounded-lg p-3 text-center hover:border-amber-600 hover:bg-amber-50 transition">
                    <span class="block text-2xl mb-1">🇲🇱</span>
                    <span class="text-sm font-medium">Mali</span>
                </a>
                <a href="#" class="border rounded-lg p-3 text-center hover:border-amber-600 hover:bg-amber-50 transition">
                    <span class="block text-2xl mb-1">🇧🇫</span>
                    <span class="text-sm font-medium">Burkina Faso</span>
                </a>
                <a href="#" class="border rounded-lg p-3 text-center hover:border-amber-600 hover:bg-amber-50 transition">
                    <span class="block text-2xl mb-1">🇬🇭</span>
                    <span class="text-sm font-medium">Ghana</span>
                </a>
                <a href="#" class="border rounded-lg p-3 text-center hover:border-amber-600 hover:bg-amber-50 transition">
                    <span class="block text-2xl mb-1">🇳🇬</span>
                    <span class="text-sm font-medium">Nigeria</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Bannière promotionnelle -->
<section class="bg-amber-600 py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Nouvelle collection</h2>
        <p class="text-amber-100 mb-4">Découvrez les créations de nos artisans pour cette saison</p>
        <a href="#" class="inline-block px-6 py-2 bg-white text-amber-600 rounded-lg font-semibold hover:bg-gray-100 transition">
            Voir la collection
        </a>
    </div>
</section>
@endsection