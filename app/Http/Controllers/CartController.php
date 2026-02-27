<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Affiche le contenu du panier
     */
    public function index()
    {
        $cart = Session::get('cart', []);
        $products = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);
            if ($product) {
                $product->quantity = $quantity;
                $products[] = $product;
                
                $price = $product->discount > 0 ? $product->discounted_price : $product->price;
                $total += $price * $quantity;
            }
        }

        return view('cart', compact('products', 'total'));
    }

    /**
     * Ajoute un produit au panier
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Session::get('cart', []);
        $productId = $request->product_id;
        
        if (isset($cart[$productId])) {
            $cart[$productId] += $request->quantity;
        } else {
            $cart[$productId] = $request->quantity;
        }

        Session::put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produit ajouté au panier',
            'cart_count' => array_sum($cart)
        ]);
    }

    /**
     * Met à jour la quantité d'un produit
     */
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = Session::get('cart', []);
        $productId = $request->product_id;

        if ($request->quantity > 0) {
            $cart[$productId] = $request->quantity;
        } else {
            unset($cart[$productId]);
        }

        Session::put('cart', $cart);

        // Recalculer le total
        $total = 0;
        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);
            if ($product) {
                $price = $product->discount > 0 ? $product->discounted_price : $product->price;
                $total += $price * $quantity;
            }
        }

        return response()->json([
            'success' => true,
            'cart_count' => array_sum($cart),
            'total' => number_format($total, 0, ',', ' ') . ' FCFA'
        ]);
    }

    /**
     * Supprime un produit du panier
     */
    public function remove($id)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }

        return redirect()->route('cart')->with('success', 'Produit retiré du panier');
    }

    /**
     * Vide le panier
     */
    public function clear()
    {
        Session::forget('cart');
        
        return redirect()->route('cart')->with('success', 'Panier vidé');
    }
}