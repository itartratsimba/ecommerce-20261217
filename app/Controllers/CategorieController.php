<?php
namespace App\Controllers;

use App\Models\CategorieModel;
use App\Models\ProduitModel;
use Flight;

class CategorieController
{
    public function show(string $id): void
    {
        $db = Flight::db();
        $id = (int) $id;

        $categorie = (new CategorieModel($db))->find($id);

        if ($categorie === null) {
            Flight::notFound();
            return;
        }

        $produits = (new ProduitModel($db))
            ->findByCategory($id);

        $categories = (new CategorieModel($db))
            ->liste_categories();

        Flight::render('produit', [
            'title' => $categorie['nom'],
            'categorie' => $categorie,
            'categorieActive' => $id,
            'produits' => $produits,
            'categories' => $categories,
        ]);
    }
}