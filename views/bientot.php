<?php
/**
 * VUE – Page pas encore réalisée (contact, réservation, mentions légales)
 * $page est fourni par index.php
 */

$noms = [
    'contact'     => 'Contact',
    'reservation' => 'Réservation',
    'mentions'    => 'Mentions légales',
];
$titrePage  = $noms[$page] ?? 'Bientôt';
$pageActive = $page;
require __DIR__ . '/partials/header.php';
?>

  <main>
    <section class="banniere">
      <h1><?= htmlspecialchars($titrePage) ?></h1>
      <p>Cette page arrive bientôt.</p>
    </section>

    <section class="cta">
      <h2>En attendant…</h2>
      <p>Découvrez notre carte ou le menu du jour.</p>
      <a href="index.php?page=carte" class="bouton">Voir la carte</a>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
