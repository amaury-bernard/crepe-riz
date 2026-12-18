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

$titrePage  = 'Menu du jour';
$pageActive = 'menu';
require __DIR__ . '/partials/header.php';
?>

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
        <a href="index.php?page=carte" class="bouton bouton-secondaire">Voir toute la carte</a>
      </article>
    </section>

    <!--
    <section class="cta">
      <h2>Une petite faim&nbsp;?</h2>
      <p>Réservez votre table en terrasse, on s'occupe du reste.</p>
      <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
    </section>
    -->
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
