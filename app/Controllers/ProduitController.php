<?php
namespace App\Controllers;
use App\Models\ProduitModel;
use App\Models\CategorieModel;
use Flight;

class ProduitController
{
    public function accueil(): void
    {
        $produits = (new ProduitModel(Flight::db()))->findAll();
        $categories = (new CategorieModel(Flight::db()))->liste_categories();

        Flight::render('accueil', [
            'produits' => $produits,
            'categories' => $categories,
        ]);
    }

    public function produits(): void
    {
        $db = Flight::db();
        $produits = (new ProduitModel($db))->findAll();
        $categories = (new CategorieModel($db))->liste_categories();

        Flight::render('produit', [
            'produits' => $produits,
            'categories' => $categories,
        ]);
    }

    public function show(string $id): void
    {
        $db = Flight::db();
        $model = new ProduitModel($db);
        $produit = $model->find((int) $id);

        if ($produit === null) {
            Flight::notFound();
            return;
        }

        $categorieModel = new CategorieModel($db);
        $categorie = $categorieModel->find((int) $produit['categorie_id']);
        $categories = $categorieModel->liste_categories();
        $recommandations = $model->similar(
            (int) $produit['id'],
            (int) $produit['categorie_id'],
            3
        );
        Flight::render('ficheProduit', [
            'produit' => $produit,
            'categorie' => $categorie,
            'recommandations' => $recommandations,
            'categories' => $categories,
        ]);
    }
}