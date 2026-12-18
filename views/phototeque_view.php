<?php
// Récupère automatiquement toutes les images du dossier ../assets
$dossier = __DIR__ . '/../photos/';
$urlBase = '../photos/';
$photos  = glob($dossier . '*.{jpg,jpeg,png,webp,gif,avif,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
natcasesort($photos);

$titrePage  = 'Photothèque';
$pageActive = 'phototeque';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Photothèque</h1>
      <p>Galettes dorées, crêpes gourmandes et terrasse face à l'océan&nbsp;: un avant-goût de votre prochaine visite.</p>
    </section>

    <!-- Introduction -->
    <section class="intro">
      <p>Parcourez nos plus belles images et laissez-vous tenter. Cliquez sur une photo pour l'agrandir.</p>
    </section>

    <!-- Galerie -->
    <section class="conteneur">
      <?php if (empty($photos)): ?>
        <p class="galerie-vide">Les photos arrivent bientôt. Revenez nous voir&nbsp;!</p>
      <?php else: ?>
        <div class="galerie">
          <?php foreach ($photos as $i => $photo): ?>
          <figure>
            <a href="<?= htmlspecialchars($photo['src']) ?>" data-index="<?= $i ?>" data-legende="<?= htmlspecialchars($photo['legende']) ?>">
              <img src="<?= htmlspecialchars($photo['src']) ?>" alt="<?= htmlspecialchars($photo['legende']) ?>" loading="lazy">
            </a>
          </figure>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Citation -->
    <section class="citation">
      <blockquote>« On mange d'abord avec les yeux, puis avec le cœur. »</blockquote>
      <cite>— L'équipe de la crêperie</cite>
    </section>

    <!-- Appel à l'action -->
    <section class="cta">
      <h2>Envie de goûter&nbsp;?</h2>
      <p>Réservez votre table en terrasse et laissez-vous porter par l'air marin.</p>
      <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
    </section>
  </main>

  <!-- Visionneuse -->
  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Agrandissement de la photo">
    <button class="fermer" aria-label="Fermer">&times;</button>
    <button class="prec" aria-label="Photo précédente">&#8249;</button>
    <img src="" alt="">
    <p></p>
    <button class="suiv" aria-label="Photo suivante">&#8250;</button>
  </div>

  <?php require __DIR__ . '/partials/footer.php'; ?>

  <script>
    (function () {
      var liens = Array.prototype.slice.call(document.querySelectorAll('.galerie a'));
      if (!liens.length) return;
      var box = document.getElementById('lightbox');
      var img = box.querySelector('img');
      var cap = box.querySelector('p');
      var courant = 0;

      function afficher(i) {
        courant = (i + liens.length) % liens.length;
        img.src = liens[courant].href;
        img.alt = cap.textContent = liens[courant].dataset.legende;
      }
      function ouvrir(i) { afficher(i); box.classList.add('ouverte'); document.body.style.overflow = 'hidden'; }
      function fermer() { box.classList.remove('ouverte'); document.body.style.overflow = ''; }

      liens.forEach(function (a, i) {
        a.addEventListener('click', function (e) { e.preventDefault(); ouvrir(i); });
      });
      box.querySelector('.fermer').addEventListener('click', fermer);
      box.querySelector('.prec').addEventListener('click', function () { afficher(courant - 1); });
      box.querySelector('.suiv').addEventListener('click', function () { afficher(courant + 1); });
      box.addEventListener('click', function (e) { if (e.target === box) fermer(); });
      document.addEventListener('keydown', function (e) {
        if (!box.classList.contains('ouverte')) return;
        if (e.key === 'Escape') fermer();
        if (e.key === 'ArrowLeft') afficher(courant - 1);
        if (e.key === 'ArrowRight') afficher(courant + 1);
      });
    })();
  </script>

</body>
</html>