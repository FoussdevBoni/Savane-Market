@extends('layouts.app')

@section('title', $title)
@section('description', $description)

@section('content')
<!-- Hero section -->
<section class="relative bg-gradient-to-b from-amber-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h1>
            <p class="text-xl text-gray-600">
                Votre passerelle vers l'authenticité et la richesse des produits africains
            </p>
        </div>
    </div>
</section>

<!-- Notre histoire -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Notre Histoire</h2>
                <div class="space-y-4 text-gray-600">
                    <p>
                        <strong class="text-gray-900">Savane Market</strong> est né d'une passion : celle de faire découvrir la richesse et la diversité de l'artisanat africain au monde entier.
                    </p>
                    <p>
                        Fondé en 2025, nous avons commencé avec une simple idée : créer un pont entre les artisans talentueux d'Afrique et les amateurs de produits authentiques, où qu'ils se trouvent.
                    </p>
                    <p>
                        Aujourd'hui, nous collaborons avec plus de <strong class="text-amber-600">50 artisans</strong> à travers l'Afrique de l'Ouest, et notre collection s'agrandit chaque jour.
                    </p>
                </div>
                
                <div class="mt-8 grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-amber-600">50+</div>
                        <div class="text-sm text-gray-500">Artisans</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-amber-600">500+</div>
                        <div class="text-sm text-gray-500">Produits</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-amber-600">1000+</div>
                        <div class="text-sm text-gray-500">Clients</div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1523805009345-74488490875d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                     alt="Artisan africain" 
                     class="rounded-lg shadow-xl">
                <div class="absolute -bottom-6 -left-6 bg-amber-600 text-white p-4 rounded-lg shadow-lg">
                    <p class="font-semibold">Authenticité garantie</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Notre mission -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Notre Mission</h2>
            <p class="text-gray-600">
                Chez Savane Market, nous croyons en un commerce plus juste et plus humain.
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Rémunération équitable</h3>
                <p class="text-gray-600">
                    Nous garantissons une juste rémunération à tous nos artisans partenaires.
                </p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Qualité certifiée</h3>
                <p class="text-gray-600">
                    Chaque produit est sélectionné avec soin pour garantir son authenticité.
                </p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Livraison mondiale</h3>
                <p class="text-gray-600">
                    Nous livrons partout dans le monde pour partager ces trésors avec tous.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Notre équipe -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Notre Équipe</h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=387&q=80" 
                     alt="Fondateur" 
                     class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                <h3 class="text-xl font-semibold">Jean Kouadio</h3>
                <p class="text-amber-600 mb-2">Fondateur</p>
                <p class="text-gray-600 text-sm">
                    Passionné d'art africain et d'entrepreneuriat social.
                </p>
            </div>
            
            <div class="text-center">
                <img src="https://images.unsplash.com/photo-1494790108777-766dab1e4c8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=387&q=80" 
                     alt="Directrice Artistique" 
                     class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                <h3 class="text-xl font-semibold">Aminata Diallo</h3>
                <p class="text-amber-600 mb-2">Directrice Artistique</p>
                <p class="text-gray-600 text-sm">
                    Experte en artisanat traditionnel et design contemporain.
                </p>
            </div>
            
            <div class="text-center">
                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=387&q=80" 
                     alt="Responsable Partenariats" 
                     class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                <h3 class="text-xl font-semibold">Moussa Traoré</h3>
                <p class="text-amber-600 mb-2">Partenariats Artisans</p>
                <p class="text-gray-600 text-sm">
                    Il parcourt l'Afrique pour dénicher les meilleurs artisans.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Valeurs -->
<section class="py-16 bg-amber-600 text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-8">Nos Valeurs</h2>
        <div class="grid md:grid-cols-4 gap-6">
            <div>
                <div class="text-4xl mb-2">🤝</div>
                <h3 class="font-semibold">Authenticité</h3>
            </div>
            <div>
                <div class="text-4xl mb-2">🌱</div>
                <h3 class="font-semibold">Durabilité</h3>
            </div>
            <div>
                <div class="text-4xl mb-2">❤️</div>
                <h3 class="font-semibold">Respect</h3>
            </div>
            <div>
                <div class="text-4xl mb-2">🌟</div>
                <h3 class="font-semibold">Excellence</h3>
            </div>
        </div>
    </div>
</section>
@endsection