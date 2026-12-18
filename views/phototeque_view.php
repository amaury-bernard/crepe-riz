<?php
// Récupère automatiquement toutes les images du dossier ../assets
$dossier = __DIR__ . '/../assets/';
$urlBase = '../assets/';
$photos  = glob($dossier . '*.{jpg,jpeg,png,webp,gif,avif,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
natcasesort($photos);

// Transforme "galette-complete_01.jpg" en "Galette complete 01"
function legende(string $chemin): string {
    $nom = pathinfo($chemin, PATHINFO_FILENAME);
    $nom = trim(preg_replace('/[-_]+/', ' ', $nom));
    return mb_strtoupper(mb_substr($nom, 0, 1)) . mb_substr($nom, 1);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Photothèque – Crêperie de l'Île de Ré</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- En-tête -->
  <header>
    <div class="conteneur entete">
      <a href="../index.php" class="logo">Crêpe-Riz</a>
      <nav>
        <ul>
          <li><a href="../index.php">Accueil</a></li>
          <li><a href="nosValeurs.php">Nos valeurs</a></li>
          <li><a href="phototeque_view.php" class="actif">Photothèque</a></li>
          <li><a href="carte.html">La carte</a></li>
          <li><a href="menu-du-jour.html">Menu du jour</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <a href="reservation.html" class="bouton">Réserver</a>
    </div>
  </header>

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
          <?php foreach ($photos as $i => $photo):
            $fichier = basename($photo);
            $src     = $urlBase . rawurlencode($fichier);
          ?>
          <figure>
            <a href="<?= htmlspecialchars($src) ?>" data-index="<?= $i ?>">
              <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($texte) ?>" loading="lazy">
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
      <a href="reservation.html" class="bouton">Réserver une table</a>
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

  <!-- Pied de page -->
  <footer>
    <div class="conteneur pied">
      <div>
        <h4>Crêpe-Riz</h4>
        <p>Adresse à compléter<br>17 – Île de Ré</p>
      </div>
      <div>
        <h4>Horaires</h4>
        <p>Tous les jours<br>12h – 14h30 · 19h – 22h</p>
      </div>
      <div>
        <h4>Suivez-nous</h4>
        <div class="sociaux">
          <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
            <svg viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814z"/><path d="M10.03 15.578v-6.16A.5.5 0 0 1 10.583 9h5.833a.5.5 0 0 1 .552.422v6.16a.5.5 0 0 1-.552.422h-5.833a.5.5 0 0 1-.553-.422z"/></svg>
          </a>
        </div>
      </div>
    </div>
    <p class="copyright">© <?php echo date('Y'); ?> Crêperie de Ré · <a href="mentions-legales.html">Mentions légales</a></p>
  </footer>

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