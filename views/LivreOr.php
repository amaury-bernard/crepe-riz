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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Livre d'or – Crêperie de l'Île de Ré</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Montserrat:wght@400;700&family=Open+Sans:wght@400;600&family=Playfair+Display:ital@1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">

  <style>
    /* ===== Livre d'or : styles propres à cette page (charte graphique) ===== */
    .page-livre-or h1,
    .page-livre-or h2,
    .page-livre-or h3 { font-family: "Cormorant Garamond", Georgia, serif; font-weight: 600; }
    .page-livre-or main { font-family: "Lora", Georgia, serif; }

    .page-livre-or .banniere h1 { font-weight: 700; }
    .page-livre-or .banniere p  { font-family: "Montserrat", Arial, sans-serif; font-size: 1rem; }

    .section-titre { text-align: center; font-size: 2rem; margin-bottom: 8px; }
    .section-sous-titre {
      text-align: center; font-family: "Montserrat", Arial, sans-serif;
      color: var(--vert); font-weight: 700; margin-bottom: 30px;
    }

    /* --- Formulaire --- */
    .zone-formulaire { padding: 60px 20px 30px; }
    .formulaire {
      background: var(--sable); border-radius: 10px; border-top: 4px solid var(--vert);
      max-width: 680px; margin: 0 auto; padding: 32px 28px;
    }
    .champ { margin-bottom: 22px; }
    .champ > label, .champ > .libelle {
      display: block; margin-bottom: 8px;
      font-family: "Montserrat", Arial, sans-serif; font-weight: 700; font-size: .95rem;
    }
    .champ input[type="text"], .champ textarea {
      width: 100%; padding: 12px 14px; border: 1px solid #d3cdc2; border-radius: 6px;
      background: var(--fond); color: var(--texte);
      font-family: "Lora", Georgia, serif; font-size: 1rem;
      transition: border-color .2s, box-shadow .2s;
    }
    .champ textarea { min-height: 150px; resize: vertical; }
    .champ input[type="text"]:focus, .champ textarea:focus {
      outline: none; border-color: var(--vert); box-shadow: 0 0 0 3px rgba(94, 116, 102, .25);
    }
    .champ.en-erreur input[type="text"], .champ.en-erreur textarea { border-color: #a63d2f; }
    .message-erreur { color: #a63d2f; font-size: .9rem; margin-top: 6px; }
    .compteur { text-align: right; font-size: .8rem; opacity: .7; margin-top: 4px; }

    /* Notation par étoiles (100 % CSS) */
    .etoiles { display: inline-flex; flex-direction: row-reverse; justify-content: flex-end; }
    .etoiles input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .etoiles label {
      font-size: 2rem; line-height: 1; cursor: pointer; padding: 0 3px;
      color: #cfc8bb; transition: color .15s, transform .15s;
    }
    .etoiles label:hover,
    .etoiles label:hover ~ label,
    .etoiles input:checked ~ label { color: var(--caramel); }
    .etoiles label:hover { transform: scale(1.15); }
    .etoiles input:focus-visible + label { outline: 2px solid var(--vert); outline-offset: 2px; border-radius: 4px; }

    /* Champ piège anti-robots, caché aux humains */
    .piege { position: absolute; left: -9999px; height: 0; overflow: hidden; }

    .page-livre-or button.bouton {
      border: none; cursor: pointer; font-family: "Montserrat", Arial, sans-serif;
      font-weight: 700; font-size: 1rem;
    }

    /* Confirmation (simulée) */
    .confirmation {
      max-width: 680px; margin: 0 auto 30px; padding: 18px 22px;
      background: var(--sable); border-left: 5px solid var(--vert); border-radius: 6px;
      display: flex; gap: 14px; align-items: flex-start;
    }
    .confirmation .pastille {
      flex: 0 0 auto; width: 34px; height: 34px; border-radius: 50%;
      background: var(--vert); color: var(--fond);
      display: flex; align-items: center; justify-content: center; font-weight: 700;
    }
    .confirmation strong { font-family: "Montserrat", Arial, sans-serif; display: block; margin-bottom: 2px; }

    /* --- Liste d'avis --- */
    .zone-avis { padding: 30px 20px 70px; }
    .liste-avis {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;
    }
    .avis {
      background: var(--sable); border-radius: 10px; padding: 26px 24px;
      border-top: 4px solid var(--vert); transition: border-color .2s, transform .2s;
    }
    .avis:hover { border-top-color: var(--caramel); transform: translateY(-3px); }
    .avis .note { color: var(--caramel); font-size: 1.3rem; letter-spacing: 2px; margin-bottom: 10px; }
    .avis blockquote { font-style: italic; margin-bottom: 16px; }
    .avis .auteur { font-family: "Montserrat", Arial, sans-serif; font-weight: 700; font-size: .95rem; }
    .avis .date { font-family: "Playfair Display", Georgia, serif; font-style: italic; color: var(--caramel); font-size: .95rem; }

    @media (max-width: 700px) {
      .formulaire { padding: 24px 18px; }
      .section-titre { font-size: 1.7rem; }
    }
  </style>
</head>
<body class="page-livre-or">

  <!-- En-tête -->
  <header>
    <div class="conteneur entete">
      <a href="../index.php" class="logo">Crêperie <span>de Ré</span></a>
      <nav>
        <ul>
          <li><a href="../index.php">Accueil</a></li>
          <li><a href="nosValeurs.php">Nos valeurs</a></li>
          <li><a href="../views/carte.php">La carte</a></li>
          <li><a href="../views/menu-du-jour.php">Menu du jour</a></li>
          <li><a href="controller_livreOr.php" class="actif">Livre d'or</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <a href="reservation.html" class="bouton">Réserver</a>
    </div>
  </header>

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

      <form class="formulaire" method="post" action="controller_livreOr.php" novalidate>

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

  <!-- Pied de page -->
  <footer>
    <div class="conteneur pied">
      <div>
        <h4>Crêperie de Ré</h4>
        <p>Adresse à compléter<br>17 – Île de Ré</p>
      </div>
      <div>
        <h4>Horaires</h4>
        <p>Tous les jours<br>12h – 14h30 · 19h – 22h</p>
      </div>
      <div>
        <h4>Suivez-nous</h4>
        <div class="sociaux">
          <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
            <svg viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814z"/><path d="M10.03 15.578v-6.16A.5.5 0 0 1 10.583 9h5.833a.5.5 0 0 1 .552.422v6.16a.5.5 0 0 1-.552.422h-5.833a.5.5 0 0 1-.553-.422z"/></svg>
          </a>
        </div>
      </div>
    </div>
    <p class="copyright">© <?php echo date('Y'); ?> Crêperie de Ré · <a href="mentions-legales.html">Mentions légales</a></p>
  </footer>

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
