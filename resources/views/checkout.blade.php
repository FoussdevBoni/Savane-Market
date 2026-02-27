@extends('layouts.app')

@section('title', 'Commande - Savane Market')

@section('content')
<section class="py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Finaliser la commande</h1>
        
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Page de paiement en cours de construction</h2>
            <p class="text-gray-500 mb-6">Nous travaillons sur cette fonctionnalité.</p>
            <a href="{{ route('cart') }}" class="inline-block px-6 py-3 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition">
                Retour au panier
            </a>
        </div>
    </div>
</section>
@endsection