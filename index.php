<?php
/**
 * POINT D'ENTRÉE UNIQUE DU SITE (routeur)
 *
 * Toutes les pages passent par ici : index.php?page=carte, index.php?page=livreor...
 * Le routeur choisit le contrôleur (ou la vue simple) à charger.
 * Avantage : tous les chemins (css/, assets/) partent de la racine du site.
 */

define('CREPE_RIZ', true); // permet aux vues de vérifier qu'on passe bien par index.php

// page demandée => fichier à charger
$routes = [
    'accueil'     => 'controllers/controller_accueil.php',
    'carte'       => 'controllers/controller_carte.php',
    'menu'        => 'views/menu-du-jour.php',
    'phototeque'  => 'controllers/phototeque_controller.php',
    'fournisseurs'=> 'controllers/controller_fournisseurs.php',
    'recompenses' => 'controllers/controller_recompenses.php',
    'livreor'     => 'controllers/controller_livreOr.php',
    'newsletter'  => 'controllers/controller_newsletter.php',
    'contact'     => 'controllers/controller_contact.php',
    // pages pas encore réalisées
    'reservation' => 'views/bientot.php',
    'mentions'    => 'views/bientot.php',
];

$page = (string) ($_GET['page'] ?? 'accueil');

// anciennes pages devenues des parties de l'accueil : on redirige vers la bonne partie
$ancres = ['valeurs' => 'valeurs', 'equipe' => 'equipe'];
if (isset($ancres[$page])) {
    header('Location: index.php#' . $ancres[$page], true, 301);
    exit;
}

// page inconnue => retour à l'accueil (on n'inclut jamais un fichier choisi par l'utilisateur)
if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    $page = 'accueil';
}

require __DIR__ . '/' . $routes[$page];
