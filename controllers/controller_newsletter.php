<?php
/**
 * CONTRÔLEUR – Newsletter (inscription)
 */

require_once __DIR__ . '/../models/modele_newsletter.php';

$erreurs = [];
$valeurs = ['email' => '', 'prenom' => ''];
$statut  = (string) ($_GET['statut'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // champ piège anti-robots
    if (!empty($_POST['site_web'])) {
        header('Location: index.php?page=newsletter&statut=ok#inscription');
        exit;
    }

    $valeurs = [
        'email'  => trim((string) ($_POST['email'] ?? '')),
        'prenom' => trim((string) ($_POST['prenom'] ?? '')),
    ];

    $abonne  = new Abonne($valeurs['email'], $valeurs['prenom']);
    $erreurs = $abonne->valider();

    if (empty($erreurs)) {
        if ($abonne->estDejaInscrit()) {
            header('Location: index.php?page=newsletter&statut=deja#inscription');
            exit;
        }
        if ($abonne->enregistrer()) {
            header('Location: index.php?page=newsletter&statut=ok#inscription');
            exit;
        }
        $erreurs['general'] = 'Une erreur est survenue, merci de réessayer plus tard.';
    }
}

$lettres = Newsletter::getLettres();

require __DIR__ . '/../views/newsletter.php';
