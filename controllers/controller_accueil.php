<?php
/**
 * CONTRÔLEUR – Accueil (vidéo de présentation + nos valeurs + notre équipe)
 *
 * Récupère les membres de l'équipe et les clips vidéo via les modèles, puis affiche la page d'accueil.
 */

require_once __DIR__ . '/../models/modele_equipe.php';
require_once __DIR__ . '/../models/modele_video.php';

// Données envoyées à la vue
$equipe = Membre::getEquipe();
$clips  = VideoPresentation::getClips();     // un ou plusieurs clips, joués à la suite
$affiche = VideoPresentation::getAffiche();

require __DIR__ . '/../views/accueil.php';
