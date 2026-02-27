@extends('layouts.app')

@section('title', 'Savane Market - Le Marché Africain en Ligne')
@section('description', 'Découvrez les meilleurs produits africains : artisanat traditionnel, mode contemporaine, gastronomie et bien plus sur Savane Market.')

@section('content')
<!-- Hero Section avec vidéo/pattern africain -->
<section class="relative bg-gradient-to-b from-amber-50 to-white overflow-hidden">
    <!-- Motif africain décoratif -->
    <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5L55 20L55 40L30 55L5 40L5 20Z' fill='%23b45309' fill-opacity='0.1'/%3E%3C/svg%3E');"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Texte -->
            <div class="text-center lg:text-left">
                <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold text-gray-900 mb-6">
                    Découvrez l'<span class="text-amber-600">Afrique</span> authentique
                </h1>
                <p class="text-lg text-gray-600 mb-8">
                    Des créateurs et artisans africains sélectionnés pour vous. 
                    Mode, décoration, gastronomie : le meilleur de l'artisanat africain livré chez vous.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#" class="px-8 py-4 bg-amber-600 text-white rounded-lg font-semibold hover:bg-amber-700 transition transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                        Découvrir la boutique
                    </a>
                    <a href="#" class="px-8 py-4 bg-white text-gray-700 rounded-lg font-semibold border border-gray-300 hover:border-amber-600 hover:text-amber-600 transition transform hover:-translate-y-0.5">
                        Nos collections
                    </a>
                </div>

                <!-- Statistiques -->
                <div class="grid grid-cols-3 gap-4 mt-12">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-amber-600">500+</div>
                        <div class="text-sm text-gray-500">Produits</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-amber-600">50+</div>
                        <div class="text-sm text-gray-500">Artisans</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-amber-600">1000+</div>
                        <div class="text-sm text-gray-500">Clients</div>
                    </div>
                </div>
            </div>

            <!-- Image hero -->
            <div class="relative">
                <div class="relative rounded-lg overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1523805009345-74488490875d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1172&q=80" 
                         alt="Artisanat africain" 
                         class="w-full h-auto">
                    <div class="absolute inset-0 bg-gradient-to-tr from-amber-600/20 to-transparent"></div>
                </div>
                
                <!-- Éléments flottants -->
                <div class="absolute -bottom-6 -left-6 bg-white rounded-lg shadow-xl p-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                            <span class="text-amber-600 text-xl">⭐</span>
                        </div>
                        <div>
                            <div class="font-semibold">Artisanat certifié</div>
                            <div class="text-sm text-gray-500">Qualité garantie</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Catégories en vedette -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos catégories</h2>
            <p class="text-gray-600">
                Explorez notre sélection de produits authentiques par catégorie
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
            <!-- Mode -->
            <a href="#" class="group relative overflow-hidden rounded-lg aspect-square">
                <img src="https://images.unsplash.com/photo-1597047084897-51e81819a499?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                     alt="Mode africaine" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                    <h3 class="font-semibold text-lg">Mode</h3>
                    <p class="text-sm text-gray-200">Vêtements & accessoires</p>
                </div>
            </a>

            <!-- Artisanat -->
            <a href="#" class="group relative overflow-hidden rounded-lg aspect-square">
                <img src="https://images.unsplash.com/photo-1612196808214-b2027f5b06d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                     alt="Artisanat africain" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                    <h3 class="font-semibold text-lg">Artisanat</h3>
                    <p class="text-sm text-gray-200">Objets d'art & décoration</p>
                </div>
            </a>

            <!-- Gastronomie -->
            <a href="#" class="group relative overflow-hidden rounded-lg aspect-square">
                <img src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                     alt="Gastronomie africaine" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                    <h3 class="font-semibold text-lg">Gastronomie</h3>
                    <p class="text-sm text-gray-200">Épices & produits locaux</p>
                </div>
            </a>

            <!-- Bijoux -->
            <a href="#" class="group relative overflow-hidden rounded-lg aspect-square">
                <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                     alt="Bijoux africains" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                    <h3 class="font-semibold text-lg">Bijoux</h3>
                    <p class="text-sm text-gray-200">Créations uniques</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Produits populaires -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Produits populaires</h2>
                <p class="text-gray-600">Les coups de coeur de la communauté</p>
            </div>
            <a href="#" class="text-amber-600 hover:text-amber-700 font-semibold flex items-center">
                Voir tout
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Produit 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                <div class="relative overflow-hidden aspect-square">
                    <img src="https://images.unsplash.com/photo-1612441804230-118bd1564704?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Produit" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <button class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
                <div class="p-4">
                    <div class="text-sm text-amber-600 mb-1">Artisanat</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Masque traditionnel</h3>
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400">
                            ★★★★★
                        </div>
                        <span class="text-sm text-gray-500 ml-2">(12)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-gray-900">45.000 FCFA</span>
                        <button class="px-3 py-1 bg-amber-600 text-white rounded hover:bg-amber-700 transition text-sm">
                            Ajouter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Produit 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                <div class="relative overflow-hidden aspect-square">
                    <img src="https://images.unsplash.com/photo-1584302179602-e4c3d3fd629d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Produit" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <button class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
                <div class="p-4">
                    <div class="text-sm text-amber-600 mb-1">Mode</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Boubou brodé</h3>
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400">
                            ★★★★☆
                        </div>
                        <span class="text-sm text-gray-500 ml-2">(8)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-gray-900">75.000 FCFA</span>
                        <button class="px-3 py-1 bg-amber-600 text-white rounded hover:bg-amber-700 transition text-sm">
                            Ajouter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Produit 3 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                <div class="relative overflow-hidden aspect-square">
                    <img src="https://images.unsplash.com/photo-1615485925760-2eae6cb83824?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Produit" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                        -20%
                    </span>
                    <button class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
                <div class="p-4">
                    <div class="text-sm text-amber-600 mb-1">Gastronomie</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Coffret épices</h3>
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400">
                            ★★★★★
                        </div>
                        <span class="text-sm text-gray-500 ml-2">(24)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xl font-bold text-gray-900">12.000 FCFA</span>
                            <span class="text-sm text-gray-400 line-through ml-2">15.000 FCFA</span>
                        </div>
                        <button class="px-3 py-1 bg-amber-600 text-white rounded hover:bg-amber-700 transition text-sm">
                            Ajouter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Produit 4 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                <div class="relative overflow-hidden aspect-square">
                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                         alt="Produit" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <button class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
                <div class="p-4">
                    <div class="text-sm text-amber-600 mb-1">Bijoux</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Collier perles</h3>
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400">
                            ★★★★☆
                        </div>
                        <span class="text-sm text-gray-500 ml-2">(6)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-gray-900">35.000 FCFA</span>
                        <button class="px-3 py-1 bg-amber-600 text-white rounded hover:bg-amber-700 transition text-sm">
                            Ajouter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bannière promotionnelle -->
<section class="bg-amber-600 py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Livraison offerte</h2>
        <p class="text-amber-100 text-lg mb-8">Pour toute première commande en Afrique de l'Ouest</p>
        <a href="#" class="inline-flex items-center px-6 py-3 bg-white text-amber-600 rounded-lg font-semibold hover:bg-gray-100 transition">
            J'en profite
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>

<!-- Témoignages -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Ils nous font confiance</h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex text-yellow-400 mb-4">★★★★★</div>
                <p class="text-gray-600 mb-4">
                    "Des produits magnifiques et authentiques. Livraison rapide et soignée."
                </p>
                <div class="font-semibold">Marie K.</div>
                <div class="text-sm text-gray-500">Abidjan</div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex text-yellow-400 mb-4">★★★★★</div>
                <p class="text-gray-600 mb-4">
                    "Je recommande vivement ! La qualité des tissus est exceptionnelle."
                </p>
                <div class="font-semibold">Thomas D.</div>
                <div class="text-sm text-gray-500">Dakar</div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex text-yellow-400 mb-4">★★★★☆</div>
                <p class="text-gray-600 mb-4">
                    "Très belle sélection d'artisanat. Service client réactif."
                </p>
                <div class="font-semibold">Aminata S.</div>
                <div class="text-sm text-gray-500">Bamako</div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-16 bg-gray-900 text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Restez connecté</h2>
        <p class="text-gray-400 mb-8">Recevez nos actualités et offres exclusives</p>
        
        <form class="max-w-md mx-auto flex">
            <input type="email" 
                   placeholder="Votre adresse email" 
                   class="flex-1 px-4 py-3 bg-gray-800 text-white rounded-l-lg focus:outline-none focus:ring-2 focus:ring-amber-600">
            <button class="px-6 py-3 bg-amber-600 text-white rounded-r-lg hover:bg-amber-700 transition font-semibold">
                S'abonner
            </button>
        </form>
    </div>
</section>
@endsection