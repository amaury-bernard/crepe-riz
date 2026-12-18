<?php
/**
 * EN-TÊTE COMMUN à toutes les pages (head + barre de navigation)
 *
 * Variables à définir dans la page AVANT d'inclure ce fichier :
 *   $titrePage   : texte de l'onglet (ex. "La carte")
 *   $pageActive  : identifiant de la page dans le menu (ex. "carte")
 *   $classeBody  : (facultatif) classe CSS ajoutée sur <body>
 */

// sécurité : si on ouvre la vue directement, on repasse par le routeur
if (!defined('CREPE_RIZ')) {
    header('Location: ../index.php');
    exit;
}

$titrePage  = $titrePage  ?? 'Crêpe Riz';
$pageActive = $pageActive ?? '';
$classeBody = $classeBody ?? '';

// Le menu : identifiant de page => texte affiché
$menu = [
    'accueil'    => 'Accueil',
    'valeurs'    => 'Nos valeurs',
    'carte'      => 'La carte',
    'menu'       => 'Menu du jour',
    'phototeque' => 'Photothèque',
    'livreor'    => "Livre d'or",
    'equipe' => 'Notre équipe',
    'newsletter' => 'Newsletter',
    'contact'    => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titrePage) ?> – Crêpe Riz, crêperie de l'Île de Ré</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Playfair+Display:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body<?= $classeBody ? ' class="' . htmlspecialchars($classeBody) . '"' : '' ?>>

  <!-- En-tête -->
  <header>
    <div class="conteneur entete">
      <a href="index.php" class="logo">
        <img src="assets/LogoCrepeRizRond.png" alt="Logo Crêpe Riz">
        <span>Crêpe Riz</span>
      </a>
      <nav>
        <ul>
          <?php foreach ($menu as $id => $texte): ?>
            <li><a href="index.php?page=<?= $id ?>"<?= $id === $pageActive ? ' class="actif"' : '' ?>><?= htmlspecialchars($texte) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <a href="index.php?page=reservation" class="bouton">Réserver</a>
    </div>
  </header>
