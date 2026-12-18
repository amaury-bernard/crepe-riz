<?php
/**
 * VUE – Réservation de table
 * Variables du contrôleur : $erreurs, $valeurs, $confirmee, $creneaux, $personnesMax, $dateMin, $dateMax
 */

if (!function_exists('e')) {
    function e(string $texte): string
    {
        return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('erreurChamp')) {
    function erreurChamp(array $erreurs, string $champ): string
    {
        return isset($erreurs[$champ])
            ? '<p class="message-erreur" id="erreur-' . $champ . '">' . e($erreurs[$champ]) . '</p>'
            : '';
    }
}

$titrePage  = 'Réserver une table';
$pageActive = 'reservation';
$classeBody = 'page-reservation';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <section class="banniere">
      <h1>Réserver une table</h1>
      <p>En salle ou en terrasse, réservez en quelques clics. Nous vous attendons&nbsp;!</p>
    </section>

    <div class="conteneur reservation">

      <section class="reservation-formulaire">

        <?php if ($confirmee): ?>
          <div class="recap" role="status">
            <span class="pastille" aria-hidden="true">✓</span>
            <h2>Votre table est réservée&nbsp;!</h2>
            <p>Merci <?= e($confirmee['nom']) ?>, nous avons bien enregistré votre réservation.</p>
            <dl>
              <dt>Date</dt><dd><?= e(ucfirst(Reservation::dateEnFrancais($confirmee['date']))) ?></dd>
              <dt>Heure</dt><dd><?= e(str_replace(':', 'h', $confirmee['heure'])) ?></dd>
              <dt>Personnes</dt><dd><?= (int) $confirmee['personnes'] ?></dd>
              <dt>Référence</dt><dd class="ref"><?= e($confirmee['ref']) ?></dd>
            </dl>
            <p class="mention">Un empêchement&nbsp;? Appelez-nous au 05 46 00 00 00 en donnant votre référence.</p>
            <a href="index.php?page=reservation" class="bouton bouton-secondaire">Faire une autre réservation</a>
          </div>
        <?php else: ?>

        <form class="formulaire" method="post" action="index.php?page=reservation" novalidate>
          <h2>Votre réservation</h2>

          <?php if (isset($erreurs['general'])): ?>
            <p class="message-erreur alerte"><?= e($erreurs['general']) ?></p>
          <?php endif; ?>

          <div class="champs-trois">
            <div class="champ <?= isset($erreurs['date']) ? 'en-erreur' : '' ?>">
              <label for="date">Date</label>
              <input type="date" id="date" name="date" required min="<?= $dateMin ?>" max="<?= $dateMax ?>"
                     value="<?= e($valeurs['date']) ?>">
              <?= erreurChamp($erreurs, 'date') ?>
            </div>

            <div class="champ <?= isset($erreurs['heure']) ? 'en-erreur' : '' ?>">
              <label for="heure">Heure</label>
              <select id="heure" name="heure" required>
                <option value="">— Choisir —</option>
                <?php foreach ($creneaux as $service => $heures): ?>
                  <optgroup label="<?= $service === 'midi' ? 'Midi' : 'Soir' ?>">
                    <?php foreach ($heures as $h): ?>
                      <option value="<?= $h ?>" <?= $valeurs['heure'] === $h ? 'selected' : '' ?>><?= str_replace(':', 'h', $h) ?></option>
                    <?php endforeach; ?>
                  </optgroup>
                <?php endforeach; ?>
              </select>
              <?= erreurChamp($erreurs, 'heure') ?>
            </div>

            <div class="champ <?= isset($erreurs['personnes']) ? 'en-erreur' : '' ?>">
              <label for="personnes">Personnes</label>
              <select id="personnes" name="personnes" required>
                <?php for ($i = 1; $i <= $personnesMax; $i++): ?>
                  <option value="<?= $i ?>" <?= (int) $valeurs['personnes'] === $i ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
              </select>
              <?= erreurChamp($erreurs, 'personnes') ?>
            </div>
          </div>

          <div class="champ <?= isset($erreurs['nom']) ? 'en-erreur' : '' ?>">
            <label for="nom">Nom et prénom</label>
            <input type="text" id="nom" name="nom" maxlength="60" required autocomplete="name" value="<?= e($valeurs['nom']) ?>">
            <?= erreurChamp($erreurs, 'nom') ?>
          </div>

          <div class="champs-cote">
            <div class="champ <?= isset($erreurs['email']) ? 'en-erreur' : '' ?>">
              <label for="email">Adresse e-mail</label>
              <input type="email" id="email" name="email" maxlength="120" required autocomplete="email" value="<?= e($valeurs['email']) ?>">
              <?= erreurChamp($erreurs, 'email') ?>
            </div>
            <div class="champ <?= isset($erreurs['telephone']) ? 'en-erreur' : '' ?>">
              <label for="telephone">Téléphone</label>
              <input type="tel" id="telephone" name="telephone" maxlength="20" required autocomplete="tel" value="<?= e($valeurs['telephone']) ?>">
              <?= erreurChamp($erreurs, 'telephone') ?>
            </div>
          </div>

          <div class="champ <?= isset($erreurs['message']) ? 'en-erreur' : '' ?>">
            <label for="message">Une précision&nbsp;? <span class="facultatif">(facultatif)</span></label>
            <textarea id="message" name="message" maxlength="300" placeholder="Terrasse si possible, chaise bébé, allergie…"><?= e($valeurs['message']) ?></textarea>
            <?= erreurChamp($erreurs, 'message') ?>
          </div>

          <div class="piege" aria-hidden="true">
            <label for="site_web">Ne pas remplir ce champ</label>
            <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
          </div>

          <button type="submit" class="bouton">Confirmer la réservation</button>
          <p class="mention">Vos coordonnées servent uniquement à gérer votre réservation.</p>
        </form>
        <?php endif; ?>
      </section>

      <aside class="reservation-infos">
        <div class="info-contact">
          <h3>Services</h3>
          <p><strong>Midi</strong> : de 12h à 13h30<br><strong>Soir</strong> : de 19h à 21h</p>
        </div>
        <div class="info-contact">
          <h3>Fermeture</h3>
          <p>Fermé le lundi de novembre à mars.</p>
        </div>
        <div class="info-contact">
          <h3>Plus de <?= $personnesMax ?> personnes&nbsp;?</h3>
          <p>Pour les groupes et privatisations, écrivez-nous.</p>
          <a href="index.php?page=contact" class="lien-fleche">Page contact →</a>
        </div>
        <div class="info-contact">
          <h3>Par téléphone</h3>
          <p><a href="tel:0546000000">05 46 00 00 00</a></p>
        </div>
      </aside>

    </div>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
