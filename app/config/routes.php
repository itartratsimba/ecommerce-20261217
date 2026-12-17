<?php

$controller = 'App\Controllers\ProduitController';

Flight::route('GET /', [$controller, 'accueil']);
Flight::route('GET /produits', function (): void {
    Flight::render('produit');
});
Flight::route('GET /produit/@id:[0-9]+', [$controller, 'show']);
