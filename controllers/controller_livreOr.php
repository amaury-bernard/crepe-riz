<?php
/**
 * CONTRÔLEUR – Livre d'or (point d'entrée de la page)
 *
 * - Affiche le formulaire et la liste d'avis
 * - Valide le formulaire envoyé en POST via le modèle Avis
 * - Simule l'envoi, puis redirige (évite le renvoi du formulaire au rafraîchissement)
 */

require_once __DIR__ . '/../models/modele_livreOr.php';

$erreurs = [];
$valeurs = ['nom' => '', 'note' => '', 'message' => ''];
$envoye  = (($_GET['envoye'] ?? '') === '1');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // champ piège anti-robots (invisible pour les humains) : on fait semblant que tout va bien
    if (!empty($_POST['site_web'])) {
        header('Location: index.php?page=livreor&envoye=1#confirmation');
        exit;
    }

    $valeurs = [
        'nom'     => trim((string) ($_POST['nom'] ?? '')),
        'note'    => (string) ($_POST['note'] ?? ''),
        'message' => trim((string) ($_POST['message'] ?? '')),
    ];

    $avis    = new Avis($valeurs['nom'], (int) $valeurs['note'], $valeurs['message']);
    $erreurs = $avis->valider();

    if (empty($erreurs) && $avis->enregistrer()) {
        // Succès (simulé) : on redirige vers la page avec le message de confirmation
        header('Location: index.php?page=livreor&envoye=1#confirmation');
        exit;
    }
}

// données envoyées à la vue
$avisListe = Avis::getExemples();

require __DIR__ . '/../views/LivreOr.php';
