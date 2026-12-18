<?php
// $evenements est fourni par le contrôleur (models/evenements_model.php)
$titrePage  = 'Événements';
$pageActive = 'evenements';
require __DIR__ . '/partials/header.php';
?>

  <style>
    /* Événements – à déplacer dans style.css si vous le souhaitez */
    .evenements { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem; padding-block: 2.5rem; }
    .evenement { display: flex; gap: 1.25rem; align-items: flex-start; }
    .evenement .date { flex: 0 0 4.5rem; text-align: center; border-radius: 10px; padding: .5rem .25rem; background: rgba(0,0,0,.06); font-family: 'Lora', serif; line-height: 1.15; }
    .evenement .date .jour { display: block; font-size: 1.8rem; font-weight: 600; }
    .evenement .date .mois { display: block; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; }
    .evenement .categorie { font-size: .75rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; opacity: .7; margin: 0 0 .2rem; }
    .evenement h3 { margin: 0 0 .35rem; }
    .evenement .quand { font-size: .9rem; opacity: .8; margin: 0 0 .6rem; }
    .evenement .tarif { font-weight: 600; margin: .6rem 0 0; }
  </style>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Événements</h1>
      <p>Soirées, ateliers et fêtes de saison : la crêperie vit au rythme de l'île.</p>
    </section>

    <!-- Introduction -->
    <section class="intro">
      <p>Tout au long de l'année, nous aimons réunir habitants et vacanciers autour d'une galette. Voici nos prochains rendez-vous&nbsp;: pensez à réserver, les places partent vite&nbsp;!</p>
    </section>

    <!-- Liste des événements -->
    <section class="conteneur">
      <?php if (empty($evenements)): ?>
        <p class="galerie-vide">Aucun événement pour le moment. Revenez bientôt&nbsp;!</p>
      <?php else: ?>
        <div class="evenements">
          <?php foreach ($evenements as $e): ?>
          <article class="carte evenement">
            <div class="date">
              <?php if ($e['jour'] !== ''): ?>
                <span class="jour"><?= htmlspecialchars($e['jour']) ?></span>
              <?php endif; ?>
              <span class="mois"><?= htmlspecialchars($e['mois']) ?></span>
            </div>
            <div>
              <p class="categorie"><?= htmlspecialchars($e['categorie']) ?></p>
              <h3><?= htmlspecialchars($e['titre']) ?></h3>
              <p class="quand"><?= htmlspecialchars($e['quand']) ?><?= $e['date'] === null ? ' · ' . htmlspecialchars($e['heure']) : '' ?></p>
              <p><?= htmlspecialchars($e['description']) ?></p>
              <p class="tarif"><?= htmlspecialchars($e['tarif']) ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- Citation -->
    <section class="citation">
      <blockquote>« Une crêperie, c'est une table où l'on revient pour les bonnes occasions. »</blockquote>
      <cite>— L'équipe de la crêperie</cite>
    </section>

    <!-- Appel à l'action -->
    <section class="cta">
      <h2>Réservez votre place</h2>
      <p>Un événement vous tente&nbsp;? Réservez votre table en terrasse.</p>
      <a href="index.php?page=reservation" class="bouton">Réserver une table</a>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>