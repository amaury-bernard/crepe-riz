<?php
/**
 * VUE – Newsletter
 * Variables du contrôleur : $erreurs, $valeurs, $statut, $lettres
 */

if (!function_exists('e')) {
    function e(string $texte): string
    {
        return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    }
}

$titrePage  = 'Newsletter';
$pageActive = 'newsletter';
$classeBody = 'page-newsletter';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <section class="banniere">
      <h1>La newsletter</h1>
      <p>Nouvelles galettes, soirées à thème et vie de la crêperie : une lettre par mois, pas plus.</p>
    </section>

    <section class="conteneur zone-formulaire" id="inscription">

      <?php if ($statut === 'ok'): ?>
        <div class="confirmation" role="status">
          <span class="pastille" aria-hidden="true">✓</span>
          <div>
            <strong>Merci, votre inscription est confirmée&nbsp;!</strong>
            Vous recevrez notre prochaine lettre dans votre boîte mail.
          </div>
        </div>
      <?php elseif ($statut === 'deja'): ?>
        <div class="confirmation" role="status">
          <span class="pastille" aria-hidden="true">i</span>
          <div>
            <strong>Vous êtes déjà inscrit&nbsp;!</strong>
            Cette adresse reçoit déjà notre newsletter.
          </div>
        </div>
      <?php endif; ?>

      <form class="formulaire" method="post" action="index.php?page=newsletter#inscription" novalidate>
        <h2>S'abonner</h2>

        <?php if (isset($erreurs['general'])): ?>
          <p class="message-erreur"><?= e($erreurs['general']) ?></p>
        <?php endif; ?>

        <div class="champ <?= isset($erreurs['email']) ? 'en-erreur' : '' ?>">
          <label for="email">Votre adresse e-mail</label>
          <input type="email" id="email" name="email" maxlength="254" required
                 placeholder="prenom.nom@exemple.fr" value="<?= e($valeurs['email']) ?>">
          <?php if (isset($erreurs['email'])): ?>
            <p class="message-erreur"><?= e($erreurs['email']) ?></p>
          <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['prenom']) ? 'en-erreur' : '' ?>">
          <label for="prenom">Votre prénom <span class="facultatif">(facultatif)</span></label>
          <input type="text" id="prenom" name="prenom" maxlength="40" value="<?= e($valeurs['prenom']) ?>">
          <?php if (isset($erreurs['prenom'])): ?>
            <p class="message-erreur"><?= e($erreurs['prenom']) ?></p>
          <?php endif; ?>
        </div>

        <div class="piege" aria-hidden="true">
          <label for="site_web">Ne pas remplir ce champ</label>
          <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="bouton">Je m'abonne</button>
        <p class="mention">Votre adresse sert uniquement à l'envoi de la newsletter. Vous pouvez vous désinscrire à tout moment.</p>
      </form>
    </section>

    <section class="conteneur zone-lettres">
      <h2 class="section-titre">Nos dernières lettres</h2>
      <p class="section-sous-titre">Un aperçu de ce qui vous attend</p>

      <div class="liste-lettres">
        <?php foreach ($lettres as $lettre): ?>
          <article class="carte lettre">
            <p class="date-lettre"><?= e($lettre['date']) ?></p>
            <h3><?= e($lettre['titre']) ?></h3>
            <p><?= e($lettre['resume']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
