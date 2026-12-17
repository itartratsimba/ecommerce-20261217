<?php
namespace App\Models;

use PDO;

class ProduitModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db
            ->query('SELECT * FROM produit ORDER BY id')
            ->fetchAll();
    }

    public function findByCategory(int $categoryId): array
    {
        $st = $this->db->prepare(
            'SELECT * FROM produit
             WHERE categorie_id = ?
             ORDER BY id'
        );
        $st->execute([$categoryId]);

        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT * FROM produit WHERE id = ?'
        );
        $st->execute([$id]);

        return $st->fetch() ?: null;
    }

    public function similar(
        int $productId,
        int $categoryId,
        int $limit = 3
    ): array {
        $limit = max(1, min(12, $limit));

        $st = $this->db->prepare(
            "SELECT * FROM produit
             WHERE id <> ?
             ORDER BY (categorie_id = ?) DESC, id DESC
             LIMIT {$limit}"
        );
        $st->execute([$productId, $categoryId]);

        return $st->fetchAll();
    }
}