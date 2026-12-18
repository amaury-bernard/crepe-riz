<?php
// $photos est fourni par le contrôleur (models/phototeque_model.php) – affichées en carrousel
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

    <!-- Carrousel -->
    <section class="conteneur zone-carrousel">
      <?php if (empty($photos)): ?>
        <p class="galerie-vide">Les photos arrivent bientôt. Revenez nous voir&nbsp;!</p>
      <?php else: ?>
        <div class="carrousel" id="carrousel" role="region" aria-roledescription="carrousel" aria-label="Photos de la crêperie">

          <div class="carrousel-piste" tabindex="0" aria-label="Photos, utilisez les flèches gauche et droite">
            <?php foreach ($photos as $i => $photo): ?>
              <figure class="diapo<?= $i === 0 ? ' active' : '' ?>" role="group" aria-roledescription="diapositive" aria-label="<?= $i + 1 ?> sur <?= count($photos) ?>">
                <a href="<?= htmlspecialchars($photo['src']) ?>" data-legende="<?= htmlspecialchars($photo['legende']) ?>">
                  <img src="<?= htmlspecialchars($photo['src']) ?>" alt="<?= htmlspecialchars($photo['legende']) ?>"
                       width="<?= $photo['largeur'] ?>" height="<?= $photo['hauteur'] ?>" <?= $i > 3 ? 'loading="lazy"' : '' ?>>
                </a>
              </figure>
            <?php endforeach; ?>
          </div>

          <button type="button" class="carrousel-fleche prec" aria-label="Photo précédente">&#8249;</button>
          <button type="button" class="carrousel-fleche suiv" aria-label="Photo suivante">&#8250;</button>
        </div>

        <!-- Repères : un point par photo + compteur + lecture automatique -->
        <div class="carrousel-controles">
          <div class="carrousel-points" aria-label="Choisir une photo">
            <?php foreach ($photos as $i => $photo): ?>
              <button type="button" class="point<?= $i === 0 ? ' actif' : '' ?>" aria-label="Photo <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button>
            <?php endforeach; ?>
          </div>
          <p class="carrousel-compteur" aria-live="polite"><span class="numero">1</span> / <?= count($photos) ?></p>
          <button type="button" class="carrousel-lecture" aria-label="Mettre en pause le défilement">❚❚</button>
        </div>
      <?php endif; ?>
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
      var carrousel = document.getElementById('carrousel');
      if (!carrousel) return;

      var piste    = carrousel.querySelector('.carrousel-piste');
      var diapos   = Array.prototype.slice.call(piste.querySelectorAll('.diapo'));
      var points   = Array.prototype.slice.call(document.querySelectorAll('.carrousel-points .point'));
      var numero   = document.querySelector('.carrousel-compteur .numero');
      var lecture  = document.querySelector('.carrousel-lecture');
      var reduit   = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var actif    = 0;
      var minuteur = null;
      var enPause  = reduit;          // pas de défilement automatique si l'utilisateur limite les animations
      var survol   = false;

      // --- Centrer une photo dans la piste ---
      function aller(i, doux) {
        actif = (i + diapos.length) % diapos.length;
        var d = diapos[actif];
        piste.scrollTo({
          left: d.offsetLeft - (piste.clientWidth - d.offsetWidth) / 2,
          behavior: (doux && !reduit) ? 'smooth' : 'auto'
        });
        majAffichage();
      }

      // --- Photo la plus proche du centre (après un glissement au doigt) ---
      function photoAuCentre() {
        var centre = piste.scrollLeft + piste.clientWidth / 2;
        var meilleur = 0, ecart = Infinity;
        diapos.forEach(function (d, i) {
          var e = Math.abs(d.offsetLeft + d.offsetWidth / 2 - centre);
          if (e < ecart) { ecart = e; meilleur = i; }
        });
        return meilleur;
      }

      function majAffichage() {
        diapos.forEach(function (d, i) { d.classList.toggle('active', i === actif); });
        points.forEach(function (p, i) {
          p.classList.toggle('actif', i === actif);
          if (i === actif) { p.setAttribute('aria-current', 'true'); } else { p.removeAttribute('aria-current'); }
        });
        numero.textContent = actif + 1;
      }

      var attente = null;
      piste.addEventListener('scroll', function () {
        clearTimeout(attente);
        attente = setTimeout(function () {
          var i = photoAuCentre();
          if (i !== actif) { actif = i; majAffichage(); }
        }, 80);
      });

      // --- Commandes ---
      carrousel.querySelector('.prec').addEventListener('click', function () { aller(actif - 1, true); relancer(); });
      carrousel.querySelector('.suiv').addEventListener('click', function () { aller(actif + 1, true); relancer(); });
      points.forEach(function (p, i) { p.addEventListener('click', function () { aller(i, true); relancer(); }); });
      piste.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft')  { e.preventDefault(); aller(actif - 1, true); relancer(); }
        if (e.key === 'ArrowRight') { e.preventDefault(); aller(actif + 1, true); relancer(); }
      });
      window.addEventListener('resize', function () { aller(actif, false); });

      // --- Défilement automatique (pause au survol, au clavier, ou avec le bouton) ---
      function demarrer() {
        clearInterval(minuteur);
        if (!enPause && !survol) {
          minuteur = setInterval(function () { aller(actif + 1, true); }, 4500);
        }
      }
      function relancer() { demarrer(); }
      function majBoutonLecture() {
        lecture.textContent = enPause ? '▶' : '❚❚';
        lecture.setAttribute('aria-label', enPause ? 'Lancer le défilement' : 'Mettre en pause le défilement');
      }
      lecture.addEventListener('click', function () { enPause = !enPause; majBoutonLecture(); demarrer(); });
      carrousel.addEventListener('mouseenter', function () { survol = true; demarrer(); });
      carrousel.addEventListener('mouseleave', function () { survol = false; demarrer(); });
      carrousel.addEventListener('focusin',   function () { survol = true; demarrer(); });
      carrousel.addEventListener('focusout',  function () { survol = false; demarrer(); });
      document.addEventListener('visibilitychange', function () { if (document.hidden) { clearInterval(minuteur); } else { demarrer(); } });

      // --- Visionneuse plein écran : clic sur la photo du centre ---
      var box = document.getElementById('lightbox');
      var img = box.querySelector('img');
      var cap = box.querySelector('p');
      var courant = 0;
      var liens = diapos.map(function (d) { return d.querySelector('a'); });

      function afficher(i) {
        courant = (i + liens.length) % liens.length;
        img.src = liens[courant].href;
        img.alt = cap.textContent = liens[courant].dataset.legende;
      }
      function ouvrir(i) { afficher(i); box.classList.add('ouverte'); document.body.style.overflow = 'hidden'; clearInterval(minuteur); box.querySelector('.fermer').focus(); }
      function fermer() { box.classList.remove('ouverte'); document.body.style.overflow = ''; aller(courant, false); demarrer(); }

      liens.forEach(function (a, i) {
        a.addEventListener('click', function (e) {
          e.preventDefault();
          if (i === actif) { ouvrir(i); } else { aller(i, true); relancer(); }   // une photo sur le côté : on la centre d'abord
        });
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

      // --- Démarrage ---
      majBoutonLecture();
      window.addEventListener('load', function () { aller(0, false); demarrer(); });
      aller(0, false);
    })();
  </script>

</body>
</html>