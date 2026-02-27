<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Savane Market') - Marché Africain en Ligne</title>
    <meta name="description" content="@yield('description', 'Découvrez les meilleurs produits africains : artisanat, mode, gastronomie et plus encore sur Savane Market.')">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css'])
    
    <!-- Alpine.js pour l'interactivité légère -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Header avec navigation -->
    <header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 lg:h-20">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <span class="text-3xl">🌍</span>
                        <span class="font-bold text-xl text-gray-900">Savane<span class="text-amber-600">Market</span></span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex lg:space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-amber-600 px-3 py-2 text-sm font-medium transition">Accueil</a>
                    <a href="{{ route('shop') }}" class="text-gray-700 hover:text-amber-600 px-3 py-2 text-sm font-medium transition">Boutique</a>
                    <a href="{{ route('categories') }}" class="text-gray-700 hover:text-amber-600 px-3 py-2 text-sm font-medium transition">Catégories</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-amber-600 px-3 py-2 text-sm font-medium transition">À propos</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-amber-600 px-3 py-2 text-sm font-medium transition">Contact</a>
                </div>

                <!-- Actions droite -->
                <div class="flex items-center space-x-4">
                    <!-- Recherche -->
                    <button class="p-2 text-gray-400 hover:text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>

                    <!-- Compte -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="p-2 text-gray-400 hover:text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </button>
                        
                        <!-- Dropdown compte -->
                        <div x-show="open" @click.away="open = false" 
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1">
                            @auth
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mon compte</a>
                                <a href="{{ route('orders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mes commandes</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Déconnexion
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Connexion</a>
                                <a href="{{ route('register') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Inscription</a>
                            @endauth
                        </div>
                    </div>

                    <!-- Panier -->
                    <a href="{{ route('cart') }}" class="p-2 text-gray-400 hover:text-gray-500 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                      <span class="cart-count absolute -top-1 -right-1 bg-amber-600 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">
    {{ Session::get('cart') ? array_sum(Session::get('cart')) : 0 }}
</span>
                    </a>

                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 text-gray-400 hover:text-gray-500">
                        <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div x-show="mobileMenuOpen" class="lg:hidden border-t py-4">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-amber-600">Accueil</a>
                <a href="{{ route('shop') }}" class="block py-2 text-gray-700 hover:text-amber-600">Boutique</a>
                <a href="{{ route('categories') }}" class="block py-2 text-gray-700 hover:text-amber-600">Catégories</a>
                <a href="{{ route('about') }}" class="block py-2 text-gray-700 hover:text-amber-600">À propos</a>
                <a href="{{ route('contact') }}" class="block py-2 text-gray-700 hover:text-amber-600">Contact</a>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- À propos -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Savane Market</h3>
                    <p class="text-gray-400 text-sm">
                        Votre marché africain en ligne. Découvrez l'authenticité et la richesse des produits africains.
                    </p>
                </div>

                <!-- Liens rapides -->
               <!-- Liens rapides -->
<div>
    <h3 class="text-lg font-semibold mb-4">Liens rapides</h3>
    <ul class="space-y-2 text-sm">
        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos</a></li>
        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
        <li><a href="{{ route('cgv') }}" class="text-gray-400 hover:text-white transition">CGV</a></li>
        <li><a href="{{ route('legal') }}" class="text-gray-400 hover:text-white transition">Mentions légales</a></li>
        <li><a href="{{ route('faq') }}" class="text-gray-400 hover:text-white transition">FAQ</a></li>
        <li><a href="{{ route('delivery') }}" class="text-gray-400 hover:text-white transition">Livraison</a></li>
        <li><a href="{{ route('returns') }}" class="text-gray-400 hover:text-white transition">Retours</a></li>
    </ul>
</div>
                <!-- Catégories -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Catégories</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Mode</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Artisanat</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Gastronomie</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Décoration</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Newsletter</h3>
                    <p class="text-gray-400 text-sm mb-4">
                        Recevez nos offres exclusives et nouveautés
                    </p>
                    <form class="flex">
                        <input type="email" placeholder="Votre email" 
                               class="flex-1 px-4 py-2 bg-gray-800 text-white rounded-l-lg focus:outline-none focus:ring-2 focus:ring-amber-600">
                        <button class="px-4 py-2 bg-amber-600 text-white rounded-r-lg hover:bg-amber-700 transition">
                            OK
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} Savane Market. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')


    <script>
function addToCart(productId, quantity) {
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le compteur du panier
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
            
            // Notification
            alert(data.message);
        }
    });
}
</script>
</body>
</html>