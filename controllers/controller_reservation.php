<?php
/**
 * CONTRÔLEUR – Réservation de table en ligne
 */

require_once __DIR__ . '/../models/modele_reservation.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$erreurs = [];
$valeurs = ['nom' => '', 'email' => '', 'telephone' => '', 'date' => '', 'heure' => '', 'personnes' => '2', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // champ piège anti-robots
    if (!empty($_POST['site_web'])) {
        header('Location: index.php?page=reservation');
        exit;
    }

    foreach ($valeurs as $champ => $defaut) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    $reservation = new Reservation($valeurs);
    $erreurs     = $reservation->valider();

    if (empty($erreurs)) {
        $enregistree = $reservation->enregistrer();
        if ($enregistree) {
            $_SESSION['reservation'] = $enregistree;
            header('Location: index.php?page=reservation&confirmee=1');
            exit;
        }
        $erreurs['general'] = 'Une erreur est survenue, merci de réessayer ou de nous appeler.';
    }
}

// récapitulatif affiché une seule fois après la redirection
$confirmee = null;
if (isset($_GET['confirmee'], $_SESSION['reservation'])) {
    $confirmee = $_SESSION['reservation'];
    unset($_SESSION['reservation']);
}

$creneaux     = Reservation::CRENEAUX;
$personnesMax = Reservation::PERSONNES_MAX;
$dateMin      = date('Y-m-d');
$dateMax      = date('Y-m-d', strtotime('+' . Reservation::JOURS_MAX . ' days'));

require __DIR__ . '/../views/reservation.php';
