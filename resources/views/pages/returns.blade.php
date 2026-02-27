@extends('layouts.app')

@section('title', $title)
@section('description', $description)

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Notre politique de retours et remboursements
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
        <!-- Timeline -->
        <div class="grid md:grid-cols-4 gap-4 mb-12">
            <div class="text-center">
                <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-amber-600 font-bold">1</span>
                </div>
                <h3 class="font-semibold">Demande</h3>
                <p class="text-sm text-gray-500">Contactez-nous sous 14 jours</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-amber-600 font-bold">2</span>
                </div>
                <h3 class="font-semibold">Validation</h3>
                <p class="text-sm text-gray-500">Nous validons votre retour</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-amber-600 font-bold">3</span>
                </div>
                <h3 class="font-semibold">Expédition</h3>
                <p class="text-sm text-gray-500">Vous renvoyez le produit</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-amber-600 font-bold">4</span>
                </div>
                <h3 class="font-semibold">Remboursement</h3>
                <p class="text-sm text-gray-500">Sous 5-10 jours ouvrés</p>
            </div>
        </div>
        
        <!-- Conditions -->
        <div class="bg-white border rounded-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Conditions de retour</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="font-semibold text-lg text-green-600 mb-4">Accepté</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Retour sous 14 jours</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Produit dans son emballage d'origine</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Étiquettes encore attachées</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Produit non utilisé</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold text-lg text-red-600 mb-4">Non accepté</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Produit endommagé par le client</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Retour après 14 jours</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Produits personnalisés</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Articles soldés</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Procédure -->
        <div class="bg-gray-50 rounded-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Comment retourner un produit ?</h2>
            <ol class="list-decimal ml-6 space-y-4">
                <li class="text-gray-700">
                    <strong>Contactez notre service client</strong> par email à retours@savanemarket.com avec votre numéro de commande et le motif du retour
                </li>
                <li class="text-gray-700">
                    <strong>Recevez votre numéro de retour</strong> et les instructions d'expédition
                </li>
                <li class="text-gray-700">
                    <strong>Emballez soigneusement</strong> le produit dans son emballage d'origine
                </li>
                <li class="text-gray-700">
                    <strong>Expédiez le colis</strong> à l'adresse indiquée (les frais de retour sont à votre charge)
                </li>
                <li class="text-gray-700">
                    <strong>Remboursement</strong> effectué sous 5-10 jours ouvrés après réception et vérification
                </li>
            </ol>
        </div>
        
        <!-- FAQ Retours -->
        <div class="space-y-4">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Questions fréquentes sur les retours</h2>
            
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">Puis-je échanger un produit plutôt que me faire rembourser ?</h3>
                <p class="text-gray-600">Oui, il est possible de demander un échange. Contactez notre service client pour vérifier la disponibilité du produit souhaité.</p>
            </div>
            
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">Qui paie les frais de retour ?</h3>
                <p class="text-gray-600">Sauf en cas de produit défectueux ou d'erreur de notre part, les frais de retour sont à la charge du client.</p>
            </div>
            
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">Quel est le délai de remboursement ?</h3>
                <p class="text-gray-600">Le remboursement est effectué sous 5 à 10 jours ouvrés après réception et vérification du colis retourné.</p>
            </div>
        </div>
    </div>
</section>
@endsection