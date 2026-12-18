<?php
/**
 * CONTRÔLEUR – Événements
 * Récupère la liste des événements via le modèle, puis affiche la vue.
 */

require_once __DIR__ . '/../models/evenements_model.php';

$evenements = Evenements::getEvenements();

require __DIR__ . '/../views/evenements.php';