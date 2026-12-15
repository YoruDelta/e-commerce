<?php
namespace app\models;

use PDO;

class Categorie {
    public PDO $db;

    public function __construct(PDO $db) { $this->db = $db;}

    public function liste_categories(){
        
    }
}