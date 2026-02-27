@extends('layouts.app')

@section('title', $title)
@section('description', $description)

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Toutes les informations sur nos modes et délais de livraison
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Tableau des tarifs -->
        <div class="bg-white border rounded-lg overflow-hidden mb-12">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Zone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Délais</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Standard</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Express</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium">Côte d'Ivoire</td>
                        <td class="px-6 py-4 whitespace-nowrap">1-2 jours</td>
                        <td class="px-6 py-4 whitespace-nowrap">2.000 FCFA</td>
                        <td class="px-6 py-4 whitespace-nowrap">5.000 FCFA</td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap font-medium">Afrique de l'Ouest</td>
                        <td class="px-6 py-4 whitespace-nowrap">2-5 jours</td>
                        <td class="px-6 py-4 whitespace-nowrap">5.000 FCFA</td>
                        <td class="px-6 py-4 whitespace-nowrap">10.000 FCFA</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium">Afrique Centrale</td>
                        <td class="px-6 py-4 whitespace-nowrap">5-8 jours</td>
                        <td class="px-6 py-4 whitespace-nowrap">8.000 FCFA</td>
                        <td class="px-6 py-4 whitespace-nowrap">15.000 FCFA</td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap font-medium">Europe</td>
                        <td class="px-6 py-4 whitespace-nowrap">5-10 jours</td>
                        <td class="px-6 py-4 whitespace-nowrap">15.000 FCFA</td>
                        <td class="px-6 py-4 whitespace-nowrap">25.000 FCFA</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium">Amériques / Asie</td>
                        <td class="px-6 py-4 whitespace-nowrap">7-15 jours</td>
                        <td class="px-6 py-4 whitespace-nowrap">20.000 FCFA</td>
                        <td class="px-6 py-4 whitespace-nowrap">35.000 FCFA</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Infos détaillées -->
        <div class="grid md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <h2 class="text-2xl font-bold text-gray-900">Livraison Standard</h2>
                <p class="text-gray-600">Notre service de livraison économique pour les clients qui ne sont pas pressés.</p>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Suivi de colis inclus</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Livraison à domicile</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Garantie "satisfait ou remboursé"</span>
                    </li>
                </ul>
            </div>
            
            <div class="space-y-6">
                <h2 class="text-2xl font-bold text-gray-900">Livraison Express</h2>
                <p class="text-gray-600">Pour les commandes urgentes, nous accélérons le processus.</p>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Priorité de traitement</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Transporteur accéléré</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>SMS de suivi en temps réel</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Conditions -->
        <div class="mt-12 p-6 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-lg mb-2">Conditions particulières</h3>
            <ul class="space-y-2 text-gray-600">
                <li>• Livraison offerte à partir de 100.000 FCFA d'achat en Afrique de l'Ouest</li>
                <li>• Les délais sont donnés à titre indicatif et peuvent varier selon la destination</li>
                <li>• En cas d'absence, un avis de passage sera déposé</li>
                <li>• Le colis peut être retiré dans le bureau de poste ou agence du transporteur le plus proche</li>
            </ul>
        </div>
    </div>
</section>
@endsection