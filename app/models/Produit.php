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

    public function trouver(int $id): ?array {
        $stmt = $this->db->prepare(
            'SELECT id, nom, prix, description, note, photo, categorie_id
            FROM produit
            WHERE id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}