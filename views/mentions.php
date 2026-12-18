<?php
/**
 * VUE – Mentions légales
 */

$titrePage  = 'Mentions légales';
$pageActive = 'mentions';
$classeBody = 'page-mentions';
require __DIR__ . '/partials/header.php';
?>

  <main>
    <section class="banniere">
      <h1>Mentions légales</h1>
      <p>Informations légales et protection de vos données personnelles.</p>
    </section>

    <div class="conteneur mentions">

      <nav class="sommaire" aria-label="Sommaire">
        <a href="#editeur">Éditeur</a>
        <a href="#hebergement">Hébergement</a>
        <a href="#propriete">Propriété intellectuelle</a>
        <a href="#donnees">Données personnelles</a>
        <a href="#cookies">Cookies</a>
        <a href="#credits">Crédits</a>
      </nav>

      <section id="editeur">
        <h2>Éditeur du site</h2>
        <p>
          <strong>Crêpe Riz</strong> – SARL au capital de 10 000 €<br>
          Quai du port, 17410 Saint-Martin-de-Ré<br>
          Téléphone : 05 46 00 00 00 · E-mail : <a href="mailto:contact@crepe-riz.fr">contact@crepe-riz.fr</a><br>
          SIRET : 851 274 309 00017 · RCS La Rochelle 851 274 309<br>
          N° de TVA intracommunautaire : FR 52 851 274 309
        </p>
        <p><strong>Directeur de la publication :</strong> Yann Le Gall, gérant.</p>
        <p><strong>Réalisation :</strong> site réalisé par des étudiants du BUT Informatique de l'IUT de Laval, dans le cadre d'un projet pédagogique.</p>
      </section>

      <section id="hebergement">
        <h2>Hébergement</h2>
        <p>
          OVH SAS<br>
          2 rue Kellermann, 59100 Roubaix<br>
          Téléphone : 1007
        </p>
      </section>

      <section id="propriete">
        <h2>Propriété intellectuelle</h2>
        <p>L'ensemble des contenus de ce site (textes, photos, logo, mise en page) est la propriété de Crêpe Riz, sauf mention contraire. Toute reproduction, totale ou partielle, sans autorisation écrite préalable est interdite.</p>
      </section>

      <section id="donnees">
        <h2>Données personnelles</h2>
        <p>Crêpe Riz est responsable des données collectées sur ce site. Elles ne sont jamais vendues ni transmises à des tiers.</p>

        <table class="tableau-donnees">
          <thead>
            <tr><th>Formulaire</th><th>Données</th><th>Utilisation</th><th>Conservation</th></tr>
          </thead>
          <tbody>
            <tr><td>Réservation</td><td>Nom, e-mail, téléphone, détails de la réservation</td><td>Gérer votre réservation</td><td>3 mois après la date réservée</td></tr>
            <tr><td>Newsletter</td><td>E-mail, prénom (facultatif)</td><td>Envoyer la newsletter</td><td>Jusqu'à votre désinscription</td></tr>
            <tr><td>Contact</td><td>Nom, e-mail, téléphone, message</td><td>Répondre à votre demande</td><td>1 an</td></tr>
            <tr><td>Livre d'or</td><td>Nom, avis</td><td>Publier votre avis</td><td>Tant que l'avis est en ligne</td></tr>
          </tbody>
        </table>

        <p>Conformément au Règlement général sur la protection des données (RGPD) et à la loi Informatique et Libertés, vous disposez d'un droit d'accès, de rectification, d'effacement et d'opposition sur vos données. Pour l'exercer, écrivez-nous à <a href="mailto:contact@crepe-riz.fr">contact@crepe-riz.fr</a>.</p>
        <p>Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la <a href="https://www.cnil.fr" target="_blank" rel="noopener">CNIL</a>.</p>
      </section>

      <section id="cookies">
        <h2>Cookies</h2>
        <p>Ce site n'utilise aucun cookie publicitaire ni de mesure d'audience. Un cookie technique de session est utilisé uniquement pour afficher le récapitulatif de votre réservation ; il est supprimé à la fermeture du navigateur.</p>
        <p>Certaines pages font appel à des services extérieurs qui peuvent recevoir votre adresse IP : Google Fonts (polices d'écriture) et OpenStreetMap (plan d'accès).</p>
      </section>

      <section id="credits">
        <h2>Crédits</h2>
        <p>Polices : Cormorant Garamond, Montserrat, Lora et Playfair Display (Google Fonts, licence libre OFL).<br>
        Plan : © contributeurs <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>.<br>
        Photos : © Crêpe Riz.</p>
      </section>

    </div>
  </main>

  <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
