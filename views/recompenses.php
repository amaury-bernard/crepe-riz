<?php
/**
 * VUE – Récompenses
 * Variables fournies par le contrôleur : $recompenses, $chiffres
 */

// Échappement pour afficher du texte en toute sécurité
if (!function_exists('e')) {
    function e(string $texte): string
    {
        return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    }
}

// Icônes des badges (dessinées en SVG, pas de logo de marque)
$icones = [
    'etoile'   => '<path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z"/>',
    'livre'    => '<path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v17H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 21.5A2.5 2.5 0 0 1 6.5 19H20v3H6.5"/><path d="M9 7h7"/>',
    'medaille' => '<circle cx="12" cy="14" r="6"/><path d="M8.5 9.2L5 2h4l3 5 3-5h4l-3.5 7.2"/><path d="M12 11.5l.9 1.8 2 .3-1.4 1.4.3 2-1.8-.9-1.8.9.3-2-1.4-1.4 2-.3z"/>',
    'label'    => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><circle cx="7" cy="7" r="1.5"/>',
];

$titrePage  = 'Récompenses';
$pageActive = 'recompenses';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Nos récompenses</h1>
      <p>Guides, voyageurs et gourmands&nbsp;: ils parlent de nous, et ça nous fait chaud au cœur.</p>
    </section>

    <!-- Chiffres clés -->
    <section class="conteneur chiffres-cles" aria-label="Chiffres clés">
      <?php foreach ($chiffres as $chiffre): ?>
        <div class="chiffre">
          <p class="valeur"><?= e($chiffre['valeur']) ?></p>
          <p class="texte"><?= e($chiffre['texte']) ?></p>
        </div>
      <?php endforeach; ?>
    </section>

    <!-- Liste des récompenses -->
    <section class="conteneur liste-recompenses">
      <?php foreach ($recompenses as $r): ?>
        <article class="recompense">
          <div class="badge" aria-hidden="true">
            <svg viewBox="0 0 24 24"><?= $icones[$r['icone']] ?? $icones['etoile'] ?></svg>
          </div>
          <div class="contenu">
            <p class="source"><?= e($r['source']) ?> <span class="annee"><?= e($r['annee']) ?></span></p>
            <h2><?= e($r['titre']) ?></h2>
            <?php if ($r['note'] !== ''): ?>
              <p class="note"><span class="prix"><?= e($r['note']) ?></span> <?= e($r['detail']) ?></p>
            <?php else: ?>
              <p class="detail"><?= e($r['detail']) ?></p>
            <?php endif; ?>
            <p><?= e($r['description']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </section>

    <!-- Appel à l'action -->
    <section class="cta fond-sable">
      <h2>À votre tour de nous juger&nbsp;!</h2>
      <p>Venez goûter nos galettes, puis laissez-nous un mot dans notre livre d'or.</p>
      <div class="boutons boutons-centres">
        <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
        <a href="index.php?page=livreor" class="bouton bouton-secondaire">Laisser un avis</a>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
