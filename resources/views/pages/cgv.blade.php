@extends('layouts.app')

@section('title', $title)
@section('description', $description)

@section('content')
<!-- Hero section -->
<section class="bg-gradient-to-b from-amber-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h1>
        <p class="text-gray-600">Dernière mise à jour : 1er mars 2025</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
        <div class="prose prose-lg max-w-none">
            <h2>Article 1 : Objet</h2>
            <p>Les présentes conditions générales de vente régissent les relations contractuelles entre la société Savane Market et tout client souhaitant effectuer un achat sur le site www.savanemarket.com.</p>
            
            <h2>Article 2 : Produits</h2>
            <p>Les produits proposés à la vente sont ceux figurant sur le site au jour de la consultation. Chaque produit fait l'objet d'un descriptif permettant d'en connaître les caractéristiques essentielles.</p>
            
            <h2>Article 3 : Prix</h2>
            <p>Les prix sont indiqués en francs CFA (FCFA) toutes taxes comprises. Ils ne comprennent pas les frais de livraison, facturés en supplément et indiqués avant la validation de la commande.</p>
            
            <h2>Article 4 : Commande</h2>
            <p>Le client passe commande sur le site internet. La validation de la commande emporte acceptation des présentes conditions générales de vente. Un email de confirmation est envoyé au client.</p>
            
            <h2>Article 5 : Paiement</h2>
            <p>Le paiement est exigible immédiatement à la date de la commande. Le client garantit à Savane Market qu'il dispose des autorisations nécessaires pour utiliser le mode de paiement choisi.</p>
            
            <h2>Article 6 : Livraison</h2>
            <p>La livraison est effectuée à l'adresse indiquée par le client lors de la commande. Les délais de livraison sont donnés à titre indicatif. En cas de dépassement de la date de livraison, le client peut annuler la commande.</p>
            
            <h2>Article 7 : Droit de rétractation</h2>
            <p>Conformément à la réglementation en vigueur, le client dispose d'un délai de 14 jours à compter de la réception du colis pour exercer son droit de rétractation, sans avoir à justifier de motifs.</p>
            
            <h2>Article 8 : Garantie</h2>
            <p>Tous les produits bénéficient de la garantie légale de conformité et de la garantie contre les vices cachés, permettant au client de retourner les produits livrés défectueux ou non conformes.</p>
            
            <h2>Article 9 : Responsabilité</h2>
            <p>Savane Market ne saurait être tenu responsable des dommages résultant d'une mauvaise utilisation du produit acheté.</p>
            
            <h2>Article 10 : Données personnelles</h2>
            <p>Les informations recueillies font l'objet d'un traitement informatique destiné à la gestion des commandes. Conformément à la loi, vous disposez d'un droit d'accès et de rectification.</p>
            
            <h2>Article 11 : Litiges</h2>
            <p>Les présentes conditions sont soumises à la loi ivoirienne. En cas de litige, les tribunaux d'Abidjan sont seuls compétents.</p>
        </div>
    </div>
</section>
@endsection