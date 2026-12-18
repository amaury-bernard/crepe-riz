<?php
/**
 * CONTRÔLEUR – La carte (point d'entrée de la page)
 *
 * - Récupère la liste des PDF (carte, boissons) via le modèle Carte
 * - Choisit le document affiché dans la visionneuse grâce au paramètre ?doc=
 *   (fonctionne sans JavaScript : les onglets sont de simples liens)
 */

require_once __DIR__ . '/../models/modele_carte.php';

$documents = Carte::getDocuments();

// Document demandé dans l'URL, sinon celui par défaut (on n'accepte que les identifiants connus)
$demande  = (string) ($_GET['doc'] ?? '');
$docActif = Carte::existe($demande) ? $demande : Carte::PAR_DEFAUT;

require __DIR__ . '/../views/carte.php';
