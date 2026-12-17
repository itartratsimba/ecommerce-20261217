<?php
namespace App\Models;

use PDO;

/** Accès aux données de la table categorie. */
class CategorieModel
{
    public function __construct(private PDO $db) {}

    public function liste_categories(): array
    {
        return $this->db
            ->query(
                'SELECT id, nom, description, image
                 FROM categorie
                 ORDER BY id'
            )
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT id, nom, description, image
             FROM categorie
             WHERE id = ?'
        );
        $st->execute([$id]);

        return $st->fetch() ?: null;
    }
}