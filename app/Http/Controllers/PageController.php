<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Page À propos
     */
    public function about()
    {
        return view('pages.about', [
            'title' => 'À propos de Savane Market',
            'description' => 'Découvrez l\'histoire et la mission de Savane Market, votre marché africain en ligne.'
        ]);
    }

    /**
     * Page Contact
     */
    public function contact()
    {
        return view('pages.contact', [
            'title' => 'Contactez Savane Market',
            'description' => 'Une question ? Besoin d\'aide ? Contactez notre équipe.'
        ]);
    }

    /**
     * Page Conditions Générales de Vente
     */
    public function cgv()
    {
        return view('pages.cgv', [
            'title' => 'Conditions Générales de Vente',
            'description' => 'Consultez nos conditions générales de vente.'
        ]);
    }

    /**
     * Page Mentions Légales
     */
    public function legal()
    {
        return view('pages.legal', [
            'title' => 'Mentions Légales',
            'description' => 'Informations légales concernant Savane Market.'
        ]);
    }

    /**
     * Page FAQ
     */
    public function faq()
    {
        return view('pages.faq', [
            'title' => 'Foire Aux Questions',
            'description' => 'Trouvez les réponses à vos questions fréquentes.'
        ]);
    }

    /**
     * Page Livraison
     */
    public function delivery()
    {
        return view('pages.delivery', [
            'title' => 'Livraison',
            'description' => 'Informations sur nos modes et délais de livraison.'
        ]);
    }

    /**
     * Page Retours
     */
    public function returns()
    {
        return view('pages.returns', [
            'title' => 'Retours et Remboursements',
            'description' => 'Notre politique de retours et remboursements.'
        ]);
    }


     /**
     * Page Boutique
     */
    public function shop()
    {
        return view('pages.shop', [
            'title' => 'Retours et Remboursements',
            'description' => 'Notre politique de retours et remboursements.'
        ]);
    }
}