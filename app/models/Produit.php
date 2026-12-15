<?php

namespace app\models;

use PDO;

class Produit {
    public function __construct(private PDO $db) {}

    public function parCategorie(int $idCategorie): array {
        $stmt = $this->db->prepare(
            'SELECT id, nom, prix, description, note, photo
             FROM produit
             WHERE categorie_id = ?
             ORDER BY id'
        );
        $stmt->execute([$idCategorie]);
        return $stmt->fetchAll();
    }
}