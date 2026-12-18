<?php
/**
 * VUE – Accueil
 * Une seule page avec trois parties : vidéo de présentation, nos valeurs, notre équipe.
 * Variable fournie par le contrôleur : $equipe (tableau de Membre)
 */

// Échappement pour afficher du texte en toute sécurité
if (!function_exists('e')) {
    function e(string $texte): string
    {
        return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    }
}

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

    <!-- ===== 1. Vidéo de présentation ===== -->
    <section class="conteneur video-presentation" id="presentation">
      <div class="video-texte">
        <h2>Découvrez notre crêperie</h2>
        <p>Entrez dans notre cuisine, rencontrez l'équipe et découvrez notre terrasse en quelques instants.</p>
        <p class="accent">Bon visionnage, et à très vite&nbsp;!</p>
        <div class="boutons">
          <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
          <a href="#valeurs" class="bouton bouton-secondaire">Nos valeurs</a>
        </div>
      </div>

      <div class="video-cadre">
        <video autoplay muted loop playsinline>
          <source src="assets/video/presentation.mp4" type="video/mp4">
          Votre navigateur ne peut pas lire cette vidéo.
        </video>
      </div>
    </section>

    <!-- ===== 2. Nos valeurs ===== -->
    <section class="section-accueil fond-sable" id="valeurs">
      <div class="conteneur">
        <h2 class="section-titre">Nos valeurs</h2>
        <p class="section-sous-titre">Une crêperie les pieds dans le sable, et un accueil comme à la maison</p>
        <p class="section-intro">Depuis notre terrasse sur l'Île de Ré, nous partageons une cuisine simple et sincère. Chaque crêpe et chaque galette reflète ce qui compte pour nous&nbsp;: de bons produits, le savoir-faire et le plaisir d'être ensemble.</p>
      </div>

      <div class="conteneur valeurs">
      <article class="carte">
        <div class="icone">
          <svg viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-11a7 7 0 0 1 14 0c0 6.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
        </div>
        <h3>Produits locaux</h3>
        <p>Fleur de sel de l'île, beurre, œufs et légumes de producteurs voisins&nbsp;: nous privilégions les circuits courts et les saisons.</p>
      </article>

      <article class="carte">
        <div class="icone">
          <svg viewBox="0 0 24 24"><path d="M3 11h18"/><path d="M5 11a7 7 0 0 0 14 0"/><path d="M12 3v4"/><path d="M8 4l1 3"/><path d="M16 4l-1 3"/></svg>
        </div>
        <h3>Fait maison</h3>
        <p>Pâtes reposées la veille, caramel au beurre salé, chantilly et compotes&nbsp;: tout est préparé dans notre cuisine.</p>
      </article>

      <article class="carte">
        <div class="icone">
          <svg viewBox="0 0 24 24"><path d="M12 22V9"/><path d="M12 9c0-3 2-5 5-6 0 3-2 5-5 6z"/><path d="M12 13c0-3-2-5-5-6 0 3 2 5 5 6z"/><path d="M12 17c0-2.5 1.7-4.2 4-5 0 2.5-1.7 4.2-4 5z"/></svg>
        </div>
        <h3>Tradition &amp; savoir-faire</h3>
        <p>Farine de sarrasin, billig et gestes transmis&nbsp;: nous respectons la recette authentique de la galette.</p>
      </article>

      <article class="carte">
        <div class="icone">
          <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M15 14.5c3 0 6 1.8 6 5.5"/></svg>
        </div>
        <h3>Convivialité</h3>
        <p>Entre amis, en famille ou en amoureux, notre terrasse est un lieu de partage où chacun se sent bienvenu.</p>
      </article>

      <article class="carte">
        <div class="icone">
          <svg viewBox="0 0 24 24"><path d="M2 16c2 0 2-1.5 4-1.5S8 16 10 16s2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5"/><path d="M2 20c2 0 2-1.5 4-1.5S8 20 10 20s2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5"/><circle cx="12" cy="8" r="3"/></svg>
        </div>
        <h3>Respect de l'île</h3>
        <p>Tri des déchets, emballages compostables et lutte contre le gaspillage&nbsp;: nous prenons soin de l'Île de Ré.</p>
      </article>

      <article class="carte">
        <div class="icone">
          <svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg>
        </div>
        <h3>Accueil chaleureux</h3>
        <p>Le sourire, l'écoute et le conseil font partie du repas. Nous voulons que vous repartiez avec l'envie de revenir.</p>
      </article>
      </div>
    </section>

    <!-- Citation -->
    <section class="citation">
      <blockquote>« Une bonne galette, c'est d'abord de bons produits et beaucoup d'amour. »</blockquote>
      <cite>— L'équipe de la crêperie</cite>
    </section>

    <!-- ===== 3. Notre équipe ===== -->
    <section class="section-accueil" id="equipe">
      <div class="conteneur">
        <h2 class="section-titre">Notre équipe</h2>
        <p class="section-sous-titre">Les visages que vous croiserez sur notre terrasse</p>
        <p class="section-intro">Derrière le billig, en pâtisserie ou en salle, chacun met son savoir-faire au service de votre assiette.</p>
      </div>

      <div class="conteneur equipe">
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
      </div>
    </section>

    <!-- Appel à l'action -->
    <section class="cta fond-sable">
      <h2>Venez nous rencontrer</h2>
      <p>Réservez votre table en terrasse et laissez-vous porter par l'air marin.</p>
      <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
