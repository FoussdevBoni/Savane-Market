@extends('layouts.app')

@section('title', $title)
@section('description', $description)

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Une question ? Besoin d'aide ? Notre équipe est là pour vous répondre.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Coordonnées -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-6 space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Nos coordonnées</h2>
                    
                    <!-- Adresse -->
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Adresse</h3>
                            <p class="text-gray-600">
                                15 Rue des Artisans<br>
                                Abidjan, Cocody<br>
                                Côte d'Ivoire
                            </p>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Email</h3>
                            <p class="text-gray-600">
                                <a href="mailto:contact@savanemarket.com" class="hover:text-amber-600">
                                    contact@savanemarket.com
                                </a>
                            </p>
                            <p class="text-gray-600">
                                <a href="mailto:support@savanemarket.com" class="hover:text-amber-600">
                                    support@savanemarket.com
                                </a>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Téléphone -->
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Téléphone</h3>
                            <p class="text-gray-600">+225 01 23 45 67 89</p>
                            <p class="text-gray-600">+225 07 89 01 23 45</p>
                            <p class="text-sm text-gray-500 mt-1">Lun-Ven, 9h-18h</p>
                        </div>
                    </div>
                    
                    <!-- Horaires -->
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Horaires</h3>
                            <p class="text-gray-600">Lundi - Vendredi: 9h - 18h</p>
                            <p class="text-gray-600">Samedi: 10h - 16h</p>
                            <p class="text-gray-600">Dimanche: Fermé</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire de contact -->
            <div class="lg:col-span-2">
                <div class="bg-white border rounded-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Envoyez-nous un message</h2>
                    
                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nom complet *
                                </label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email *
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-transparent">
                            </div>
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                Sujet *
                            </label>
                            <select id="subject" 
                                    name="subject" 
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-transparent">
                                <option value="">Sélectionnez un sujet</option>
                                <option value="info">Demande d'information</option>
                                <option value="order">Question sur une commande</option>
                                <option value="product">Information sur un produit</option>
                                <option value="partnership">Devenir partenaire</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                Message *
                            </label>
                            <textarea id="message" 
                                      name="message" 
                                      rows="6" 
                                      required
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-transparent"></textarea>
                        </div>
                        
                        <div>
                            <button type="submit" 
                                    class="w-full md:w-auto px-8 py-3 bg-amber-600 text-white font-semibold rounded-lg hover:bg-amber-700 transition">
                                Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Carte -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Nous trouver</h2>
        <div class="bg-gray-300 h-96 rounded-lg flex items-center justify-center">
            <p class="text-gray-600">Carte interactive à intégrer (Google Maps)</p>
        </div>
    </div>
</section>

<!-- FAQ rapide -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Questions fréquentes</h2>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div class="border rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-2">Quels sont les délais de livraison ?</h3>
                <p class="text-gray-600">
                    Les délais varient selon votre localisation. Comptez 2-5 jours ouvrés pour l'Afrique de l'Ouest, et 5-10 jours pour le reste du monde.
                </p>
            </div>
            
            <div class="border rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-2">Comment retourner un produit ?</h3>
                <p class="text-gray-600">
                    Vous disposez de 14 jours pour retourner un produit qui ne vous conviendrait pas. Consultez notre page Retours pour plus d'infos.
                </p>
            </div>
            
            <div class="border rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-2">Les produits sont-ils authentiques ?</h3>
                <p class="text-gray-600">
                    Absolument ! Nous travaillons directement avec des artisans certifiés et vérifions chaque produit.
                </p>
            </div>
            
            <div class="border rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-2">Comment devenir vendeur ?</h3>
                <p class="text-gray-600">
                    Si vous êtes artisan, contactez-nous via notre formulaire avec le sujet "Devenir partenaire".
                </p>
            </div>
        </div>
        
        <div class="text-center mt-8">
            <a href="{{ route('faq') }}" class="text-amber-600 hover:text-amber-700 font-semibold">
                Voir toutes les FAQs →
            </a>
        </div>
    </div>
</section>
@endsection