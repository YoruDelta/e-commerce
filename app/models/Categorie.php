<?php
namespace app\models;

use PDO;

class Categorie {
    public PDO $db;

    public function __construct(PDO $db) { $this->db = $db;}
    public function liste_categories(): array {
        return $this->db->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
    }

    public function trouver(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id, nom FROM categorie WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
}