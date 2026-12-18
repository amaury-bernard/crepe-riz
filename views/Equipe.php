<?php
/**
 * VUE – Notre équipe
 * Variable fournie par le contrôleur : $equipe (tableau de Membre)
 */

// Échappement pour afficher du texte en toute sécurité
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notre équipe – Crêpe Riz, crêperie de l'Île de Ré</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;700&family=Lora:ital,wght@0,400;0,600;1,400&family=Playfair+Display:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- En-tête -->
  <header>
    <div class="conteneur entete">
      <a href="../index.php" class="logo">
        <img src="../assets/LogoCrepeRizRond.png" alt="Logo Crêpe Riz">
        <span>Crêpe Riz</span>
      </a>
      <nav>
        <ul>
          <li><a href="../index.php">Accueil</a></li>
          <li><a href="nosValeurs.php">Nos valeurs</a></li>
          <li><a href="../controllers/controller_equipe.php" class="actif">Notre équipe</a></li>
          <li><a href="carte.html">La carte</a></li>
          <li><a href="menu-du-jour.html">Menu du jour</a></li>
          <li><a href="../controllers/controller_livreOr.php">Livre d'or</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <a href="reservation.html" class="bouton">Réserver</a>
    </div>
  </header>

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
            <img class="portrait" src="../<?= e($membre->getPhoto()) ?>" alt="Portrait de <?= e($membre->getNom()) ?>">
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
      <a href="reservation.html" class="bouton">Réserver une table</a>
    </section>
  </main>

  <!-- Pied de page -->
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
        <p><a href="#">Facebook</a> · <a href="#">Instagram</a> · <a href="#">Twitter</a></p>
      </div>
    </div>
    <p class="copyright">© <?php echo date('Y'); ?> Crêpe Riz · <a href="mentions-legales.html">Mentions légales</a></p>
  </footer>

</body>
</html>
