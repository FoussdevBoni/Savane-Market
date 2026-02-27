@extends('layouts.app')

@section('title', $title)
@section('description', $description)

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Retrouvez les réponses aux questions les plus fréquentes
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
        <!-- Catégories FAQ -->
        <div class="flex flex-wrap gap-2 mb-8 justify-center">
            <button class="px-4 py-2 bg-amber-600 text-white rounded-full text-sm">Toutes</button>
            <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">Commandes</button>
            <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">Livraison</button>
            <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">Paiements</button>
            <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">Retours</button>
            <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">Produits</button>
        </div>
        
        <!-- Accordéon FAQ -->
        <div class="space-y-4" x-data="{ open: null }">
            <!-- Question 1 -->
            <div class="border rounded-lg">
                <button @click="open = open === 1 ? null : 1" 
                        class="w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="font-semibold text-lg">Comment passer une commande ?</span>
                    <svg class="w-5 h-5 transform transition" 
                         :class="{ 'rotate-180': open === 1 }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === 1" 
                     x-collapse
                     class="px-6 pb-4 text-gray-600">
                    Pour passer une commande :
                    <ol class="list-decimal ml-6 mt-2 space-y-1">
                        <li>Parcourez notre catalogue et sélectionnez vos produits</li>
                        <li>Ajoutez-les à votre panier</li>
                        <li>Rendez-vous dans votre panier pour finaliser</li>
                        <li>Renseignez vos informations de livraison</li>
                        <li>Choisissez votre mode de paiement</li>
                        <li>Confirmez votre commande</li>
                    </ol>
                    <p class="mt-2">Vous recevrez un email de confirmation dès que votre commande sera validée.</p>
                </div>
            </div>
            
            <!-- Question 2 -->
            <div class="border rounded-lg">
                <button @click="open = open === 2 ? null : 2" 
                        class="w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="font-semibold text-lg">Quels sont les modes de paiement acceptés ?</span>
                    <svg class="w-5 h-5 transform transition" 
                         :class="{ 'rotate-180': open === 2 }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === 2" 
                     x-collapse
                     class="px-6 pb-4 text-gray-600">
                    <p>Nous acceptons plusieurs modes de paiement :</p>
                    <ul class="list-disc ml-6 mt-2 space-y-1">
                        <li>Carte bancaire (Visa, Mastercard, American Express)</li>
                        <li>Mobile Money (Orange Money, Moov Money, MTN Money)</li>
                        <li>PayPal</li>
                        <li>Virement bancaire</li>
                        <li>Paiement à la livraison (selon zones)</li>
                    </ul>
                </div>
            </div>
            
            <!-- Question 3 -->
            <div class="border rounded-lg">
                <button @click="open = open === 3 ? null : 3" 
                        class="w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="font-semibold text-lg">Quels sont les délais de livraison ?</span>
                    <svg class="w-5 h-5 transform transition" 
                         :class="{ 'rotate-180': open === 3 }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === 3" 
                     x-collapse
                     class="px-6 pb-4">
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-semibold">Afrique de l'Ouest</h4>
                            <p class="text-gray-600">2-5 jours ouvrés</p>
                        </div>
                        <div>
                            <h4 class="font-semibold">Reste de l'Afrique</h4>
                            <p class="text-gray-600">5-8 jours ouvrés</p>
                        </div>
                        <div>
                            <h4 class="font-semibold">Europe</h4>
                            <p class="text-gray-600">5-10 jours ouvrés</p>
                        </div>
                        <div>
                            <h4 class="font-semibold">Amériques / Asie</h4>
                            <p class="text-gray-600">7-15 jours ouvrés</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Question 4 -->
            <div class="border rounded-lg">
                <button @click="open = open === 4 ? null : 4" 
                        class="w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="font-semibold text-lg">Comment retourner un produit ?</span>
                    <svg class="w-5 h-5 transform transition" 
                         :class="{ 'rotate-180': open === 4 }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === 4" 
                     x-collapse
                     class="px-6 pb-4 text-gray-600">
                    <p class="mb-2">Vous disposez de <strong>14 jours</strong> après réception pour retourner un produit.</p>
                    <p>Conditions de retour :</p>
                    <ul class="list-disc ml-6 mt-2 space-y-1">
                        <li>Produit dans son état d'origine</li>
                        <li>Emballage intact</li>
                        <li>Étiquettes attachées</li>
                    </ul>
                    <p class="mt-2">Contactez notre service client pour initier un retour.</p>
                </div>
            </div>
            
            <!-- Question 5 -->
            <div class="border rounded-lg">
                <button @click="open = open === 5 ? null : 5" 
                        class="w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="font-semibold text-lg">Les produits sont-ils authentiques ?</span>
                    <svg class="w-5 h-5 transform transition" 
                         :class="{ 'rotate-180': open === 5 }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === 5" 
                     x-collapse
                     class="px-6 pb-4 text-gray-600">
                    <p>Oui, tous nos produits sont 100% authentiques et proviennent directement d'artisans et créateurs africains.</p>
                    <p class="mt-2">Nous travaillons en partenariat avec des artisans certifiés et vérifions chaque produit avant expédition.</p>
                </div>
            </div>
            
            <!-- Question 6 -->
            <div class="border rounded-lg">
                <button @click="open = open === 6 ? null : 6" 
                        class="w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="font-semibold text-lg">Puis-je suivre ma commande ?</span>
                    <svg class="w-5 h-5 transform transition" 
                         :class="{ 'rotate-180': open === 6 }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === 6" 
                     x-collapse
                     class="px-6 pb-4 text-gray-600">
                    <p>Absolument ! Une fois votre commande expédiée, vous recevrez :</p>
                    <ul class="list-disc ml-6 mt-2 space-y-1">
                        <li>Un email avec votre numéro de suivi</li>
                        <li>Un lien pour suivre votre colis en temps réel</li>
                        <li>Des notifications à chaque étape clé</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Contact si pas de réponse -->
        <div class="mt-12 text-center bg-gray-50 p-8 rounded-lg">
            <h3 class="text-xl font-semibold mb-2">Vous n'avez pas trouvé votre réponse ?</h3>
            <p class="text-gray-600 mb-6">Notre équipe est là pour vous aider</p>
            <a href="{{ route('contact') }}" 
               class="inline-block px-6 py-3 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition">
                Contactez-nous
            </a>
        </div>
    </div>
</section>
@endsection