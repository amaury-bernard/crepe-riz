<?php
/**
 * CONTRÔLEUR – Accueil (vidéo de présentation + nos valeurs + notre équipe)
 *
 * Récupère les membres de l'équipe via le modèle, puis affiche la page d'accueil.
 */

require_once __DIR__ . '/../models/modele_equipe.php';

// Données envoyées à la vue
$equipe = Membre::getEquipe();

require __DIR__ . '/../views/accueil.php';
