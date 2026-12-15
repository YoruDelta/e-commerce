<?php

namespace app\controllers;

use app\models\Categorie;
use app\models\Produit;
use Flight;

class PageController {
    public Categorie $categorie;
    public Produit $produit;

    public function __construct() {
        $this->categorie = new Categorie(Flight::db());
        $this->produit   = new Produit(Flight::db());
    }

    public function page(string $vue, string $titre, array $donnees = []) {
        $cats = $this->categorie->liste_categories();
        Flight::render('partials/header', ['categories' => $cats], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $titre]);
    }

    public function produitsParCategorie(int $id) {
        $categorie = $this->categorie->trouver($id);
        if ($categorie === null) {
            Flight::notFound();
            return;
        }
        $this->page('produits', $categorie['nom'], [
            'categorie' => $categorie,
            'produits'  => $this->produit->parCategorie($id),
        ]);
    }

    public function fiche(int $id) {
        $produit = $this->produit->trouver($id);
        if ($produit === null) {
            Flight::notFound();
            return;
        }
        $this->page('fiche', $produit['nom'], ['produit' => $produit]);
    }
}