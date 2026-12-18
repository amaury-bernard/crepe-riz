<?php
/**
 * VUE – Livre d'or
 * Variables fournies par le contrôleur : $erreurs, $valeurs, $envoye, $avisListe
 */

// Petite fonction d'échappement pour afficher du texte en toute sécurité
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

// Affiche une note sous forme d'étoiles (ex. 4 => ★★★★☆)
function etoiles(int $note): string
{
    return str_repeat('★', $note) . str_repeat('☆', 5 - $note);
}

$titrePage  = 'Livre d\'or';
$pageActive = 'livreor';
$classeBody = 'page-livre-or';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Livre d'or</h1>
      <p>Vous avez poussé la porte de notre terrasse&nbsp;? Laissez-nous un mot, il nous fait toujours chaud au cœur.</p>
    </section>

    <!-- Formulaire -->
    <section class="conteneur zone-formulaire">
      <h2 class="section-titre">Laisser un avis</h2>
      <p class="section-sous-titre">Votre expérience compte pour nous</p>

      <?php if ($envoye): ?>
        <div class="confirmation" id="confirmation" role="status">
          <span class="pastille" aria-hidden="true">✓</span>
          <div>
            <strong>Merci, votre avis a bien été envoyé&nbsp;!</strong>
            Toute l'équipe de la crêperie vous remercie pour votre message.
          </div>
        </div>
      <?php endif; ?>

      <form class="formulaire" method="post" action="index.php?page=livreor" novalidate>

        <!-- Nom -->
        <div class="champ <?= isset($erreurs['nom']) ? 'en-erreur' : '' ?>">
          <label for="nom">Votre prénom ou nom</label>
          <input type="text" id="nom" name="nom" maxlength="60" required
                 value="<?= e($valeurs['nom']) ?>"
                 <?= isset($erreurs['nom']) ? 'aria-invalid="true" aria-describedby="erreur-nom"' : '' ?>>
          <?php if (isset($erreurs['nom'])): ?>
            <p class="message-erreur" id="erreur-nom"><?= e($erreurs['nom']) ?></p>
          <?php endif; ?>
        </div>

        <!-- Note -->
        <div class="champ <?= isset($erreurs['note']) ? 'en-erreur' : '' ?>">
          <span class="libelle" id="libelle-note">Votre note</span>
          <div class="etoiles" role="radiogroup" aria-labelledby="libelle-note">
            <?php for ($i = 5; $i >= 1; $i--): ?>
              <input type="radio" id="note<?= $i ?>" name="note" value="<?= $i ?>"
                     <?= ((string) $i === $valeurs['note']) ? 'checked' : '' ?>>
              <label for="note<?= $i ?>" title="<?= $i ?> sur 5"><span aria-hidden="true">★</span><span class="sr-only" style="position:absolute;left:-9999px;"><?= $i ?> sur 5</span></label>
            <?php endfor; ?>
          </div>
          <?php if (isset($erreurs['note'])): ?>
            <p class="message-erreur"><?= e($erreurs['note']) ?></p>
          <?php endif; ?>
        </div>

        <!-- Message -->
        <div class="champ <?= isset($erreurs['message']) ? 'en-erreur' : '' ?>">
          <label for="message">Votre message</label>
          <textarea id="message" name="message" maxlength="500" required
                    <?= isset($erreurs['message']) ? 'aria-invalid="true" aria-describedby="erreur-message"' : '' ?>><?= e($valeurs['message']) ?></textarea>
          <?php if (isset($erreurs['message'])): ?>
            <p class="message-erreur" id="erreur-message"><?= e($erreurs['message']) ?></p>
          <?php endif; ?>
          <p class="compteur"><span id="compteur-caracteres">0</span> / 500</p>
        </div>

        <!-- Champ piège anti-robots -->
        <div class="piege" aria-hidden="true">
          <label for="site_web">Ne pas remplir ce champ</label>
          <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="bouton">Envoyer mon avis</button>
      </form>
    </section>

    <!-- Liste d'avis -->
    <section class="conteneur zone-avis">
      <h2 class="section-titre">Ils nous ont écrit</h2>
      <p class="section-sous-titre">Quelques mots de nos clients</p>

      <div class="liste-avis">
        <?php foreach ($avisListe as $avis): ?>
          <article class="avis">
            <p class="note" aria-label="Note : <?= (int) $avis['note'] ?> sur 5"><?= etoiles((int) $avis['note']) ?></p>
            <blockquote>« <?= e($avis['message']) ?> »</blockquote>
            <p class="auteur"><?= e($avis['nom']) ?></p>
            <p class="date"><?= e($avis['date']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

  <script>
    // Compteur de caractères du message
    (function () {
      var zone = document.getElementById('message');
      var compteur = document.getElementById('compteur-caracteres');
      if (!zone || !compteur) return;
      function maj() { compteur.textContent = zone.value.length; }
      zone.addEventListener('input', maj);
      maj();
    })();
  </script>

</body>
</html>
