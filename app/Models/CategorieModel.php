<?php
namespace App\Models;

use PDO;
class CategorieModel
{
    public function __construct(private PDO $db) {}

    public function liste_categories(): array
    {
        return $this->db->query('SELECT * FROM categorie')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM categorie WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

}
