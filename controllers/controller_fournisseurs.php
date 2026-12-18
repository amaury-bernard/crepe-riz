<?php
/**
 * CONTRÔLEUR – Nos fournisseurs
 * Récupère la liste des producteurs via le modèle, puis affiche la vue.
 */

require_once __DIR__ . '/../models/modele_fournisseurs.php';

$fournisseurs = Fournisseur::getFournisseurs();

require __DIR__ . '/../views/fournisseurs.php';
