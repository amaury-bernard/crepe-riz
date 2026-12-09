<?php
$jours = ['', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
$mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
$dateDuJour = $jours[date('N')] . ' ' . date('j') . ' ' . $mois[date('n')] . ' ' . date('Y');

// Un menu par jour de la semaine (1 = lundi ... 7 = dimanche)
$menus = [
    1 => ['galette' => 'La Complète', 'dessert' => 'Crêpe beurre & sucre'],
    2 => ['galette' => 'La Chèvre-Miel', 'dessert' => 'Crêpe citron-sucre'],
    3 => ['galette' => 'La Rétaise', 'dessert' => 'Crêpe caramel beurre salé'],
    4 => ['galette' => 'La Forestière', 'dessert' => 'Crêpe chocolat maison'],
    5 => ['galette' => 'La Marine', 'dessert' => 'Crêpe pommes-caramel'],
    6 => ['galette' => 'La Paysanne', 'dessert' => 'La Suzette'],
    7 => ['galette' => 'La Fleur de Sel', 'dessert' => 'La Gourmande'],
];
$menuDuJour = $menus[date('N')];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu du jour – Crêpe Riz, crêperie de l'Île de Ré</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;700&family=Lora:ital,wght@0,400;0,600;1,400&family=Playfair+Display:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <header>
    <div class="conteneur entete">
      <a href="../index.php" class="logo">
        <img src="../assets/LogoCrepeRizRond.png" alt="Logo Crêpe Riz">
        <span>Crêpe Riz</span>
      </a>
      <nav>
        <ul>
          <li><a href="../index.php">Accueil</a></li>
          <li><a href="nosValeurs.php">Nos valeurs</a></li>
          <li><a href="carte.php">La carte</a></li>
          <li><a href="menu-du-jour.php" class="actif">Menu du jour</a></li>
          <li><a href="../controllers/controller_livreOr.php">Livre d'or</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <a href="reservation.html" class="bouton">Réserver</a>
    </div>
  </header>

  <main>
    <section class="banniere">
      <h1>Menu du jour</h1>
      <p>Chaque jour, une galette, une crêpe et une boisson choisies par le chef.</p>
    </section>

    <section class="conteneur zone-menu">
      <article class="carte menu-du-jour">
        <p class="date-du-jour"><?= $dateDuJour ?></p>
        <h2>Le menu d'aujourd'hui</h2>
        <ul>
          <li><span>Galette</span> <?= $menuDuJour['galette'] ?></li>
          <li><span>Dessert</span> <?= $menuDuJour['dessert'] ?></li>
          <li><span>Boisson</span> Une bolée de cidre ou un jus de pomme</li>
        </ul>
        <p class="prix">16,50 €</p>
        <a href="carte.php" class="bouton bouton-secondaire">Voir toute la carte</a>
      </article>
    </section>

    <!--
    <section class="cta">
      <h2>Une petite faim&nbsp;?</h2>
      <p>Réservez votre table en terrasse, on s'occupe du reste.</p>
      <a href="reservation.html" class="bouton">Réserver une table</a>
    </section>
    -->
  </main>

  <footer>
    <div class="conteneur pied">
      <div>
        <h4>Crêpe Riz</h4>
        <p>Adresse à compléter<br>17 – Île de Ré</p>
      </div>
      <div>
        <h4>Horaires</h4>
        <p>Tous les jours<br>12h – 14h30 · 19h – 22h</p>
      </div>
      <div>
        <h4>Suivez-nous</h4>
        <p><a href="#">Facebook</a> · <a href="#">Instagram</a> · <a href="#">Twitter</a></p>
      </div>
    </div>
    <p class="copyright">© <?= date('Y') ?> Crêpe Riz · <a href="mentions-legales.html">Mentions légales</a></p>
  </footer>

</body>
</html>
