<?php
$titrePage  = 'La carte';
$pageActive = 'carte';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <section class="banniere">
      <h1>La carte</h1>
      <p>Galettes de sarrasin, crêpes au froment et boissons de chez nous, à consulter ou à télécharger.</p>
    </section>

    <section class="intro">
      <p>Notre carte suit les saisons et les arrivages de nos producteurs. Elle est disponible en PDF&nbsp;: ouvrez-la dans votre navigateur ou gardez-la sur votre téléphone.</p>
    </section>

    <section class="conteneur documents">

      <article class="carte document">
        <div class="icone">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="3.5"/><path d="M2 4v5a1.5 1.5 0 0 0 3 0V4"/><path d="M3.5 9v11"/><path d="M21 4c-1.5 0-2.5 2-2.5 5h2.5"/><path d="M21 4v16"/></svg>
        </div>
        <h3>La carte</h3>
        <p>Nos galettes de sarrasin, nos crêpes sucrées au froment et nos menus.</p>
        <div class="actions">
          <a href="assets/pdf/carte.pdf" class="bouton" target="_blank">Consulter</a>
          <a href="assets/pdf/carte.pdf" class="bouton bouton-secondaire" download>Télécharger</a>
        </div>
      </article>

      <article class="carte document">
        <div class="icone">
          <svg viewBox="0 0 24 24"><path d="M7 3h10l-1 7a4 4 0 0 1-8 0z"/><path d="M12 14v6"/><path d="M8.5 21h7"/><path d="M7.5 7h9"/></svg>
        </div>
        <h3>Les boissons</h3>
        <p>Cidres fermiers, vins de l'île, softs artisanaux et boissons chaudes.</p>
        <div class="actions">
          <a href="assets/pdf/boissons.pdf" class="bouton" target="_blank">Consulter</a>
          <a href="assets/pdf/boissons.pdf" class="bouton bouton-secondaire" download>Télécharger</a>
        </div>
      </article>

    </section>

    <section class="conteneur infos-carte">
      <div class="info">
        <h3>Menu du jour</h3>
        <p>En plus de la carte, une formule qui change chaque jour selon le marché et l'humeur du chef.</p>
        <a href="index.php?page=menu" class="lien-fleche">Voir le menu du jour →</a>
      </div>
      <div class="info">
        <h3>Allergènes</h3>
        <p>La liste des allergènes de chaque plat est disponible sur demande auprès de notre équipe.</p>
      </div>
    </section>

    <!--
    <section class="cta">
      <h2>Une petite faim&nbsp;?</h2>
      <p>Réservez votre table en terrasse, on s'occupe du reste.</p>
      <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
    </section>
    -->
  </main>

<<<<<<< HEAD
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
        <div class="sociaux">
          <a href="https://www.facebook.com/people/La-Fiancée-du-Pirate/100047349892078/" target="_blank" rel="noopener noreferrer" aria-label="Facebook – La Fiancée du Pirate">
            <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="https://www.instagram.com/la_fiancee_du_pirate/" target="_blank" rel="noopener noreferrer" aria-label="Instagram – La Fiancée du Pirate">
            <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="https://www.youtube.com/channel/UCa0A_bAmstBpfKUOnpMgjJg" target="_blank" rel="noopener noreferrer" aria-label="YouTube – La Fiancée du Pirate">
            <svg viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814z"/><path d="M10.03 15.578v-6.16A.5.5 0 0 1 10.583 9h5.833a.5.5 0 0 1 .552.422v6.16a.5.5 0 0 1-.552.422h-5.833a.5.5 0 0 1-.553-.422z"/></svg>
          </a>
        </div>
      </div>
    </div>
    <p class="copyright">© <?= date('Y') ?> Crêpe Riz · <a href="mentions-legales.html">Mentions légales</a></p>
  </footer>
=======
  <?php require __DIR__ . '/partials/footer.php'; ?>
>>>>>>> 68a2ce2a0f3ae4a7d2f68b162858b9784b79a49c

</body>
</html>
