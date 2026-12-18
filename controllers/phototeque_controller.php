<?php
/**
 * CONTRÔLEUR – Photothèque
 * Récupère la liste des photos via le modèle, puis affiche la vue.
 */

require_once __DIR__ . '/../models/phototeque_model.php';

$photos = Phototeque::getPhotos();

require __DIR__ . '/../views/phototeque_view.php';
