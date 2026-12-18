<?php
/**
 * CONTRÔLEUR – Contact (formulaire + localisation)
 *
 * - Affiche le formulaire et les coordonnées de la crêperie
 * - Valide le formulaire envoyé en POST via le modèle MessageContact
 * - Simule l'envoi, puis redirige (évite le renvoi du formulaire au rafraîchissement)
 */

require_once __DIR__ . '/../models/modele_contact.php';

$erreurs = [];
$valeurs = ['nom' => '', 'email' => '', 'telephone' => '', 'sujet' => '', 'message' => ''];
$envoye  = (($_GET['envoye'] ?? '') === '1');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // champ piège anti-robots (invisible pour les humains) : on fait semblant que tout va bien
    if (!empty($_POST['site_web'])) {
        header('Location: index.php?page=contact&envoye=1#confirmation');
        exit;
    }

    foreach ($valeurs as $champ => $vide) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    $message = new MessageContact($valeurs['nom'], $valeurs['email'], $valeurs['telephone'], $valeurs['sujet'], $valeurs['message']);
    $erreurs = $message->valider();

    if (empty($erreurs) && $message->envoyer()) {
        header('Location: index.php?page=contact&envoye=1#confirmation');
        exit;
    }
}

// données envoyées à la vue
$sujets      = MessageContact::SUJETS;
$coordonnees = MessageContact::getCoordonnees();

require __DIR__ . '/../views/contact.php';
