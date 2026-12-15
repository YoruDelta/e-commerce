<?php
require __DIR__ . '/../vendor/autoload.php';

use app\controllers\PageController;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.debug', true);

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

$page = new PageController();
Flight::group('', function () use ($page) {
    Flight::route('GET /', function () use ($page) {
        $page->page('home', 'Accueil');
    });

    Flight::route('GET /categorie/@id:[0-9]+', function ($id) use ($page) {
        $page->produitsParCategorie((int) $id);
    });

    Flight::route('GET /produit/@id:[0-9]+', function ($id) use ($page) {
        $page->fiche((int) $id);
    }  );
});

Flight::start();