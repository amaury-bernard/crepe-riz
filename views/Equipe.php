<?php
/**
 * VUE – Notre équipe
 * Variable fournie par le contrôleur : $equipe (tableau de Membre)
 */

// Échappement pour afficher du texte en toute sécurité
if (!function_exists('e')) {
    function e(string $texte): string
    {
        return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    }
}

$titrePage  = 'Notre équipe';
$pageActive = 'equipe';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Notre équipe</h1>
      <p>Des visages souriants, des mains qui savent tourner une galette et une même envie&nbsp;: vous faire passer un bon moment.</p>
    </section>

    <!-- Introduction -->
    <section class="intro">
      <p>Derrière le billig, en pâtisserie ou en salle, chacun met son savoir-faire au service de votre assiette. Voici celles et ceux que vous croiserez sur notre terrasse.</p>
    </section>

    <!-- Membres -->
    <section class="conteneur equipe">
      <?php foreach ($equipe as $membre): ?>
        <article class="carte membre">
          <?php if ($membre->getPhoto() !== ''): ?>
            <img class="portrait" src="<?= e($membre->getPhoto()) ?>" alt="Portrait de <?= e($membre->getNom()) ?>">
          <?php else: ?>
            <div class="portrait initiales" aria-hidden="true"><?= e($membre->getInitiales()) ?></div>
          <?php endif; ?>
          <div class="infos">
            <h3><?= e($membre->getNom()) ?></h3>
            <p class="accent role"><?= e($membre->getRole()) ?></p>
            <p><?= e($membre->getDescription()) ?></p>
            <p class="specialite"><strong>Sa préférée&nbsp;:</strong> <?= e($membre->getSpecialite()) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </section>

    <!-- Citation -->
    <section class="citation">
      <blockquote>« Ici, on cuisine comme on aimerait être servi&nbsp;: avec du temps, du beurre salé et le sourire. »</blockquote>
      <cite>— Armelle, fondatrice</cite>
    </section>

    <!-- Appel à l'action -->
    <section class="cta">
      <h2>Venez nous rencontrer</h2>
      <p>Réservez votre table en terrasse, on se fera un plaisir de vous accueillir.</p>
      <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
