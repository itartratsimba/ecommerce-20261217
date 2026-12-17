<?php
namespace App\Controllers;
use App\Models\ProduitModel;
use Flight;

class ProduitController
{
    public function accueil(): void
    {
        $produits = (new ProduitModel(Flight::db()))->findAll();

        Flight::render('accueil', [
            'produits' => $produits,
        ]);
        //  Flight::render('accueil');
    }

    public function show(string $id): void
    {
        $produit = (new ProduitModel(Flight::db()))->find((int) $id);

        if ($produit === null) {
            Flight::notFound();
            return;
        }

        Flight::render('ficheProduit', [
            'produit' => $produit,
        ]);

        // Flight::render('ficheProduit');
    }
}