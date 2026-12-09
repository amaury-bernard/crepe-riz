<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>La carte – Crêpe Riz, crêperie de l'Île de Ré</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;700&family=Lora:ital,wght@0,400;0,600;1,400&family=Playfair+Display:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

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
          <li><a href="carte.php" class="actif">La carte</a></li>
          <li><a href="menu-du-jour.php">Menu du jour</a></li>
          <li><a href="../controllers/controller_livreOr.php">Livre d'or</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <a href="reservation.html" class="bouton">Réserver</a>
    </div>
  </header>

  <main>
    <section class="banniere">
      <h1>La carte</h1>
      <p>Galettes de sarrasin, crêpes au froment et boissons de chez nous, à consulter ou à télécharger.</p>
    </section>

    <section class="intro">
      <p>Notre carte suit les saisons et les arrivages de nos producteurs. Elle est disponible en PDF&nbsp;: ouvrez-la dans votre navigateur ou gardez-la sur votre téléphone.</p>
    </section>

    <section class="conteneur documents">

      <article class="carte document">
        <div class="icone">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="3.5"/><path d="M2 4v5a1.5 1.5 0 0 0 3 0V4"/><path d="M3.5 9v11"/><path d="M21 4c-1.5 0-2.5 2-2.5 5h2.5"/><path d="M21 4v16"/></svg>
        </div>
        <h3>La carte</h3>
        <p>Nos galettes de sarrasin, nos crêpes sucrées au froment et nos menus.</p>
        <div class="actions">
          <a href="../assets/pdf/carte.pdf" class="bouton" target="_blank">Consulter</a>
          <a href="../assets/pdf/carte.pdf" class="bouton bouton-secondaire" download>Télécharger</a>
        </div>
      </article>

      <article class="carte document">
        <div class="icone">
          <svg viewBox="0 0 24 24"><path d="M7 3h10l-1 7a4 4 0 0 1-8 0z"/><path d="M12 14v6"/><path d="M8.5 21h7"/><path d="M7.5 7h9"/></svg>
        </div>
        <h3>Les boissons</h3>
        <p>Cidres fermiers, vins de l'île, softs artisanaux et boissons chaudes.</p>
        <div class="actions">
          <a href="../assets/pdf/boissons.pdf" class="bouton" target="_blank">Consulter</a>
          <a href="../assets/pdf/boissons.pdf" class="bouton bouton-secondaire" download>Télécharger</a>
        </div>
      </article>

    </section>

    <section class="conteneur infos-carte">
      <div class="info">
        <h3>Menu du jour</h3>
        <p>En plus de la carte, une formule qui change chaque jour selon le marché et l'humeur du chef.</p>
        <a href="menu-du-jour.php" class="lien-fleche">Voir le menu du jour →</a>
      </div>
      <div class="info">
        <h3>Allergènes</h3>
        <p>La liste des allergènes de chaque plat est disponible sur demande auprès de notre équipe.</p>
      </div>
    </section>

    <!--
    <section class="cta">
      <h2>Une petite faim&nbsp;?</h2>
      <p>Réservez votre table en terrasse, on s'occupe du reste.</p>
      <a href="reservation.html" class="bouton">Réserver une table</a>
    </section>
    -->
  </main>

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
    <p class="copyright">© <?= date('Y') ?> Crêpe Riz · <a href="mentions-legales.html">Mentions légales</a></p>
  </footer>

</body>
</html>
