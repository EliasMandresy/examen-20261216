<?php
namespace App\Models;

use PDO;

class ParcelleModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM parcelle ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM parcelle WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
