<?php
namespace App\Models;

use PDO;

class ProduitModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db
            ->query('SELECT * FROM produit')
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM produit WHERE id = ?'
        );
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }
}