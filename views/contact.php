<?php
/**
 * VUE – Contact (formulaire + localisation)
 * Variables fournies par le contrôleur : $erreurs, $valeurs, $envoye, $sujets, $coordonnees
 */

// Échappement pour afficher du texte en toute sécurité
if (!function_exists('e')) {
    function e(string $texte): string
    {
        return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    }
}

// Affiche le message d'erreur d'un champ, s'il y en a un
function erreurChamp(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ])
        ? '<p class="message-erreur" id="erreur-' . $champ . '">' . e($erreurs[$champ]) . '</p>'
        : '';
}

// Attributs d'accessibilité d'un champ en erreur
function ariaChamp(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? 'aria-invalid="true" aria-describedby="erreur-' . $champ . '"' : '';
}

$titrePage  = 'Contact';
$pageActive = 'contact';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Contact</h1>
      <p>Une question, une réservation de groupe, un événement&nbsp;? Écrivez-nous ou passez nous voir sur le port.</p>
    </section>

    <div class="conteneur contact">

      <!-- Formulaire -->
      <section class="contact-formulaire">
        <h2>Nous écrire</h2>
        <p class="sous-titre">Nous répondons sous 48&nbsp;h</p>

        <?php if ($envoye): ?>
          <div class="confirmation" id="confirmation" role="status">
            <span class="pastille" aria-hidden="true">✓</span>
            <div>
              <strong>Merci, votre message a bien été envoyé&nbsp;!</strong>
              Nous vous répondrons très vite par e-mail.
            </div>
          </div>
        <?php endif; ?>

        <form class="formulaire" method="post" action="index.php?page=contact" novalidate>

          <div class="champs-cote">
            <!-- Nom -->
            <div class="champ <?= isset($erreurs['nom']) ? 'en-erreur' : '' ?>">
              <label for="nom">Nom et prénom</label>
              <input type="text" id="nom" name="nom" maxlength="60" required autocomplete="name"
                     value="<?= e($valeurs['nom']) ?>" <?= ariaChamp($erreurs, 'nom') ?>>
              <?= erreurChamp($erreurs, 'nom') ?>
            </div>

            <!-- Téléphone -->
            <div class="champ <?= isset($erreurs['telephone']) ? 'en-erreur' : '' ?>">
              <label for="telephone">Téléphone <span class="facultatif">(facultatif)</span></label>
              <input type="tel" id="telephone" name="telephone" maxlength="20" autocomplete="tel"
                     value="<?= e($valeurs['telephone']) ?>" <?= ariaChamp($erreurs, 'telephone') ?>>
              <?= erreurChamp($erreurs, 'telephone') ?>
            </div>
          </div>

          <!-- E-mail -->
          <div class="champ <?= isset($erreurs['email']) ? 'en-erreur' : '' ?>">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" maxlength="120" required autocomplete="email"
                   value="<?= e($valeurs['email']) ?>" <?= ariaChamp($erreurs, 'email') ?>>
            <?= erreurChamp($erreurs, 'email') ?>
          </div>

          <!-- Sujet -->
          <div class="champ <?= isset($erreurs['sujet']) ? 'en-erreur' : '' ?>">
            <label for="sujet">Sujet</label>
            <select id="sujet" name="sujet" required <?= ariaChamp($erreurs, 'sujet') ?>>
              <option value="">— Choisissez un sujet —</option>
              <?php foreach ($sujets as $valeur => $texte): ?>
                <option value="<?= e($valeur) ?>" <?= $valeurs['sujet'] === $valeur ? 'selected' : '' ?>><?= e($texte) ?></option>
              <?php endforeach; ?>
            </select>
            <?= erreurChamp($erreurs, 'sujet') ?>
          </div>

          <!-- Message -->
          <div class="champ <?= isset($erreurs['message']) ? 'en-erreur' : '' ?>">
            <label for="message">Votre message</label>
            <textarea id="message" name="message" maxlength="1000" required <?= ariaChamp($erreurs, 'message') ?>><?= e($valeurs['message']) ?></textarea>
            <?= erreurChamp($erreurs, 'message') ?>
            <p class="compteur"><span id="compteur-caracteres">0</span> / 1000</p>
          </div>

          <!-- Champ piège anti-robots -->
          <div class="piege" aria-hidden="true">
            <label for="site_web">Ne pas remplir ce champ</label>
            <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
          </div>

          <button type="submit" class="bouton">Envoyer mon message</button>
        </form>
      </section>

      <!-- Localisation -->
      <aside class="contact-infos">
        <h2>Nous trouver</h2>

        <div class="carte-plan">
          <iframe src="<?= e($coordonnees['carte']) ?>" title="Plan d'accès à la crêperie Crêpe Riz" loading="lazy"></iframe>
        </div>
        <a href="<?= e($coordonnees['itineraire']) ?>" class="lien-fleche" target="_blank" rel="noopener">Calculer mon itinéraire →</a>

        <div class="info-contact">
          <h3>Adresse</h3>
          <p><?= e($coordonnees['adresse']) ?><br><?= e($coordonnees['ville']) ?></p>
        </div>

        <div class="info-contact">
          <h3>Téléphone &amp; e-mail</h3>
          <p>
            <a href="tel:<?= e(str_replace(' ', '', $coordonnees['telephone'])) ?>"><?= e($coordonnees['telephone']) ?></a><br>
            <a href="mailto:<?= e($coordonnees['email']) ?>"><?= e($coordonnees['email']) ?></a>
          </p>
        </div>

        <div class="info-contact">
          <h3>Horaires</h3>
          <?php foreach ($coordonnees['horaires'] as $jours => $heures): ?>
            <p><strong><?= e($jours) ?></strong><br><?= e($heures) ?></p>
          <?php endforeach; ?>
        </div>
      </aside>

    </div>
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
