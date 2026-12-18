<?php
/**
 * CONTRÔLEUR – Récompenses
 * Récupère les distinctions et les chiffres clés via le modèle, puis affiche la vue.
 */

require_once __DIR__ . '/../models/modele_recompenses.php';

$recompenses = Recompense::getRecompenses();
$chiffres    = Recompense::getChiffres();

require __DIR__ . '/../views/recompenses.php';
