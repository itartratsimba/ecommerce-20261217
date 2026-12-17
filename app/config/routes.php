<?php

$controller = 'App\Controllers\ProduitController';

Flight::route('GET /', [$controller, 'accueil']);
Flight::route('GET /produits', [$controller, 'produits']);
Flight::route('GET /produit/@id:[0-9]+', [$controller, 'show']);

$categorieController = 'App\\Controllers\\CategorieController';

Flight::route(
    'GET /categorie/@id:[0-9]+',
    [$categorieController, 'show']
);