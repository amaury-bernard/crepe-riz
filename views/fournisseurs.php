<?php
/**
 * VUE – Nos fournisseurs
 * Variable fournie par le contrôleur : $fournisseurs
 */

$titrePage  = 'Nos fournisseurs';
$pageActive = 'fournisseurs';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Nos fournisseurs</h1>
      <p>Des producteurs de confiance, proches de l'île, qui font la qualité de chaque galette et de chaque crêpe.</p>
    </section>

    <!-- Introduction -->
    <section class="intro">
      <p>Nous choisissons nos partenaires pour leur sérieux et leur passion. Voici les trois producteurs qui nous accompagnent chaque jour&nbsp;: le blé, le lait et les œufs.</p>
    </section>

    <!-- Fournisseurs -->
    <section class="conteneur valeurs fournisseurs">
      <?php foreach ($fournisseurs as $f):
        $img = $f['image'];
      ?>
      <article class="carte fournisseur">
        <?php if ($img): ?>
          <img class="photo" src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($f['produit'] . ' – ' . $f['nom']) ?>" loading="lazy">
        <?php else: ?>
          <div class="photo-vide"><?= htmlspecialchars($f['produit']) ?></div>
        <?php endif; ?>
        <div class="contenu">
          <p class="produit"><?= htmlspecialchars($f['produit']) ?></p>
          <h3><?= htmlspecialchars($f['nom']) ?></h3>
          <?php if ($f['lieu'] !== ''): ?>
            <p class="lieu"><?= htmlspecialchars($f['lieu']) ?></p>
          <?php endif; ?>
          <p><?= htmlspecialchars($f['texte']) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </section>

    <!-- Citation -->
    <section class="citation">
      <blockquote>« Derrière chaque galette, il y a des mains qui cultivent, qui traient et qui récoltent. »</blockquote>
      <cite>— L'équipe de la crêperie</cite>
    </section>

    <!-- Appel à l'action -->
    <section class="cta">
      <h2>Venez goûter le résultat</h2>
      <p>Réservez votre table en terrasse et savourez des produits d'ici.</p>
      <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>