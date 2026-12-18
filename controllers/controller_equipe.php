<?php
/**
 * CONTRÔLEUR – Équipe (point d'entrée de la page)
 *
 * Récupère les membres via le modèle, puis affiche la vue.
 */

require_once __DIR__ . '/../models/modele_equipe.php';

// Données envoyées à la vue
$equipe = Membre::getEquipe();

require __DIR__ . '/../views/Equipe.php';
