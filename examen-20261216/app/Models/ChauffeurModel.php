<?php
namespace App\Models;

use PDO;

class ChauffeurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM chauffeur ORDER BY nom, prenom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM chauffeur WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
