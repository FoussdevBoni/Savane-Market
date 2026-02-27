@extends('layouts.app')

@section('title', $title)
@section('description', $description)

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h1>
        <p class="text-gray-600">Conformément aux dispositions des articles 6-III et 19 de la loi n° 2004-575 du 21 juin 2004 pour la Confiance dans l'économie numérique.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
        <div class="space-y-8">
            <!-- Éditeur du site -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Éditeur du site
                </h2>
                <div class="space-y-2 text-gray-700">
                    <p><strong>Raison sociale :</strong> Savane Market SARL</p>
                    <p><strong>Capital social :</strong> 5.000.000 FCFA</p>
                    <p><strong>RCCM :</strong> CI-ABJ-2025-B-12345</p>
                    <p><strong>N° CC :</strong> 123456789</p>
                    <p><strong>Siège social :</strong> 15 Rue des Artisans, Cocody, Abidjan, Côte d'Ivoire</p>
                    <p><strong>Téléphone :</strong> +225 01 23 45 67 89</p>
                    <p><strong>Email :</strong> contact@savanemarket.com</p>
                </div>
            </div>

            <!-- Directeur de publication -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Directeur de la publication
                </h2>
                <p class="text-gray-700">
                    <strong>Jean Kouadio</strong>, en qualité de Gérant de Savane Market SARL.<br>
                    Email : jean.kouadio@savanemarket.com
                </p>
            </div>

            <!-- Hébergement -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                    </svg>
                    Hébergement
                </h2>
                <div class="space-y-2 text-gray-700">
                    <p><strong>Hébergeur :</strong> Hostinger International</p>
                    <p><strong>Adresse :</strong> 61 rue Lordou Vironos, 6023 Larnaca, Chypre</p>
                    <p><strong>Site web :</strong> www.hostinger.com</p>
                    <p><strong>Email :</strong> support@hostinger.com</p>
                </div>
            </div>

            <!-- Propriété intellectuelle -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Propriété intellectuelle
                </h2>
                <div class="space-y-4 text-gray-700">
                    <p>L'ensemble du site Savane Market (www.savanemarket.com), incluant sa structure, son design, ses textes, images, photographies, logos et marques, est protégé par les droits de propriété intellectuelle.</p>
                    <p>Toute reproduction, représentation, modification, publication, adaptation totale ou partielle du site, quel que soit le procédé utilisé, est interdite sans l'autorisation écrite préalable de Savane Market SARL.</p>
                    <p>Les marques et logos figurant sur le site sont des marques déposées par Savane Market SARL ou ses partenaires. Toute utilisation sans autorisation est interdite.</p>
                </div>
            </div>

            <!-- Données personnelles -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Données personnelles
                </h2>
                <div class="space-y-4 text-gray-700">
                    <p>Conformément à la loi n° 2013-450 du 19 juin 2013 relative à la protection des données à caractère personnel en Côte d'Ivoire, vous disposez d'un droit d'accès, de rectification et de suppression des données vous concernant.</p>
                    <p>Pour exercer ce droit, contactez-nous à :</p>
                    <ul class="list-disc ml-6 mt-2">
                        <li>Email : dpo@savanemarket.com</li>
                        <li>Courrier : Savane Market SARL, 15 Rue des Artisans, Cocody, Abidjan, Côte d'Ivoire</li>
                    </ul>
                    <p class="mt-2">Les informations collectées via le site sont utilisées uniquement dans le cadre de la relation commerciale et ne sont en aucun cas cédées à des tiers.</p>
                </div>
            </div>

            <!-- Cookies -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Cookies
                </h2>
                <div class="space-y-4 text-gray-700">
                    <p>Le site www.savanemarket.com utilise des cookies pour améliorer l'expérience utilisateur et réaliser des statistiques de visite.</p>
                    <p>En naviguant sur notre site, vous acceptez l'utilisation de cookies. Vous pouvez à tout moment paramétrer vos préférences via les options de votre navigateur.</p>
                    <p>Types de cookies utilisés :</p>
                    <ul class="list-disc ml-6 mt-2">
                        <li>Cookies techniques (nécessaires au fonctionnement du site)</li>
                        <li>Cookies analytiques (mesure d'audience)</li>
                        <li>Cookies fonctionnels (mémorisation de vos préférences)</li>
                    </ul>
                </div>
            </div>

            <!-- Limitation de responsabilité -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Limitation de responsabilité
                </h2>
                <div class="space-y-4 text-gray-700">
                    <p>Savane Market SARL s'efforce d'assurer l'exactitude et la mise à jour des informations diffusées sur ce site. Toutefois, nous ne pouvons garantir l'exhaustivité et l'absence de modification par un tiers.</p>
                    <p>Nous déclinons toute responsabilité :</p>
                    <ul class="list-disc ml-6 mt-2">
                        <li>En cas d'inexactitude ou d'omission dans les informations fournies</li>
                        <li>En cas de dommages résultant d'une intrusion frauduleuse d'un tiers</li>
                        <li>En cas de dommages directs ou indirects liés à l'utilisation du site</li>
                    </ul>
                </div>
            </div>

            <!-- Droit applicable -->
            <div class="bg-white border rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                    Droit applicable
                </h2>
                <p class="text-gray-700">
                    Les présentes mentions légales sont soumises au droit ivoirien. En cas de litige, et après l'échec de toute tentative de recherche d'une solution amiable, les tribunaux d'Abidjan sont seuls compétents.
                </p>
            </div>

            <!-- Crédits -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Crédits</h2>
                <ul class="space-y-2 text-gray-700">
                    <li><strong>Création du site :</strong> Savane Market SARL</li>
                    <li><strong>Photographies :</strong> Unsplash, Pexels, et collections personnelles des artisans</li>
                    <li><strong>Icônes :</strong> Heroicons</li>
                    <li><strong>Polices :</strong> Inter (Google Fonts)</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection