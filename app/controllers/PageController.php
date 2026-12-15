<?php 

namespace app\controllers;

use app\models\Categorie;
use Flight;

class PageController {
    public Categorie $categorie;

    public function __construct() {
        $this->categorie = new Categorie(Flight::db());
    }

    public function page(string $vue, string $titre, array $donnees = []) {
        $cats = $this->categorie->liste_categories();
        Flight::render('partials/header', ['categories' => $cats], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $titre]);    
    }
}