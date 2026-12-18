<?php
/**
 * VUE – Accueil (vidéo de présentation)
 */

$titrePage  = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <!-- Bannière d'accueil -->
    <section class="banniere">
      <h1>Bienvenue chez Crêpe Riz</h1>
      <p>Crêpes et galettes maison, servies en terrasse au cœur de l'Île de Ré.</p>
    </section>

    <!-- Vidéo de présentation -->
    <section class="conteneur video-presentation">
      <div class="video-texte">
        <h2>Découvrez notre crêperie</h2>
        <p>Entrez dans notre cuisine, rencontrez l'équipe et découvrez notre terrasse en quelques instants.</p>
        <p class="accent">Bon visionnage, et à très vite&nbsp;!</p>
        <div class="boutons">
          <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
          <a href="index.php?page=carte" class="bouton bouton-secondaire">Voir la carte</a>
        </div>
      </div>

      <div class="video-cadre">
        <video autoplay muted loop playsinline>
          <source src="assets/video/presentation.mp4" type="video/mp4">
          Votre navigateur ne peut pas lire cette vidéo.
        </video>
      </div>
    </section>

    <!-- Lien vers Nos valeurs -->
    <section class="citation">
      <blockquote>« Une bonne galette, c'est d'abord de bons produits et beaucoup d'amour. »</blockquote>
      <p class="lien-valeurs"><a href="index.php?page=valeurs">Découvrir nos valeurs →</a></p>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
