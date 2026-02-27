@extends('layouts.app')

@section('title', 'Mon Panier - Savane Market')

@section('content')
<!-- Fil d'Ariane -->
<section class="bg-gray-50 py-4">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-amber-600">Accueil</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">Mon Panier</span>
        </div>
    </div>
</section>

<section class="py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Mon Panier</h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        @if(count($products) > 0)
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Liste des produits -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantité</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($products as $product)
                                    @php
                                        $price = $product->discount > 0 ? $product->discounted_price : $product->price;
                                        $subtotal = $price * $product->quantity;
                                    @endphp
                                    <tr class="cart-item" data-id="{{ $product->id }}">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded">
                                                <div class="ml-4">
                                                    <a href="{{ route('product.show', $product->slug) }}" class="font-semibold hover:text-amber-600">
                                                        {{ $product->name }}
                                                    </a>
                                                    <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($product->discount > 0)
                                                <span class="font-semibold">{{ number_format($price, 0, ',', ' ') }} FCFA</span>
                                                <span class="text-sm text-gray-400 line-through block">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                                            @else
                                                <span class="font-semibold">{{ number_format($price, 0, ',', ' ') }} FCFA</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex border rounded w-24">
                                                <button class="px-2 py-1 hover:bg-gray-100 update-quantity" data-action="decrease">-</button>
                                                <input type="number" value="{{ $product->quantity }}" min="1" max="{{ $product->stock }}" 
                                                       class="w-10 text-center border-x quantity-input" readonly>
                                                <button class="px-2 py-1 hover:bg-gray-100 update-quantity" data-action="increase">+</button>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-semibold subtotal">
                                            {{ number_format($subtotal, 0, ',', ' ') }} FCFA
                                        </td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('cart.remove', $product->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <div class="p-4 border-t flex justify-between">
                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                    Vider le panier
                                </button>
                            </form>
                            <a href="{{ route('shop') }}" class="text-amber-600 hover:text-amber-700 text-sm">
                                Continuer mes achats
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Résumé de la commande -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                        <h2 class="text-lg font-semibold mb-4">Résumé de la commande</h2>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Sous-total</span>
                                <span class="font-semibold" id="cart-subtotal">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Livraison</span>
                                <span class="text-green-600">Gratuite</span>
                            </div>
                        </div>
                        
                        <div class="border-t pt-4 mb-6">
                            <div class="flex justify-between font-semibold text-lg">
                                <span>Total</span>
                                <span id="cart-total">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                        
                        <a href="{{ route('checkout') }}" class="block w-full bg-amber-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-amber-700 transition">
                            Passer la commande
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Votre panier est vide</h2>
                <p class="text-gray-500 mb-6">Découvrez nos produits et faites vos achats !</p>
                <a href="{{ route('shop') }}" class="inline-block px-6 py-3 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition">
                    Découvrir la boutique
                </a>
            </div>
        @endif
    </div>
</section>

@if(count($products) > 0)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mise à jour de la quantité
    document.querySelectorAll('.update-quantity').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            const productId = row.dataset.id;
            const input = row.querySelector('.quantity-input');
            let quantity = parseInt(input.value);
            
            if (this.dataset.action === 'increase') {
                quantity++;
            } else if (this.dataset.action === 'decrease' && quantity > 1) {
                quantity--;
            } else {
                return;
            }
            
            // Appel AJAX pour mettre à jour
            fetch('{{ route("cart.update") }}', {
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
                    input.value = quantity;
                    
                    // Mettre à jour le sous-total de la ligne
                    const price = parseFloat(row.querySelector('td:nth-child(2) .font-semibold').textContent.replace(/[^0-9]/g, ''));
                    const subtotal = price * quantity;
                    row.querySelector('.subtotal').textContent = new Intl.NumberFormat('fr-FR').format(subtotal) + ' FCFA';
                    
                    // Mettre à jour le total général
                    document.getElementById('cart-subtotal').textContent = data.total;
                    document.getElementById('cart-total').textContent = data.total;
                    
                    // Mettre à jour le compteur dans le header
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                }
            });
        });
    });
});
</script>
@endpush
@endif
@endsection