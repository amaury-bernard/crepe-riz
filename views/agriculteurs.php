<?php
// ===== À MODIFIER : informations des fournisseurs =====
// "mots" = mots-clés cherchés dans le nom des fichiers du dossier ../assets
// (ex. ble.jpg, farine-ble-noir.png, lait.webp, oeufs.jpg...)
$fournisseurs = [
    [
        'produit' => 'Blé noir',
        'nom'     => 'Jean-Yves',
        'texte'   => 'Notre farine de sarrasin, moulue avec soin, donne aux galettes leur belle couleur et leur goût authentique.',
        'mots'    => ['ble', 'sarrasin', 'farine'],
    ],
    [
        'produit' => 'Lait',
        'nom'     => 'Bernard Serveau',
        'texte'   => 'Un lait frais, collecté près de chez nous, pour des pâtes à crêpes onctueuses et un beurre de qualité.',
        'mots'    => ['lait', 'ferme', 'vache'],
    ],
    [
        'produit' => 'Œufs',
        'nom'     => 'Les poules de Joseph',
        'texte'   => 'Des œufs de poules élevées en plein air, livrés régulièrement pour garantir toute leur fraîcheur.',
        'mots'    => ['oeuf', 'oeufs', 'poule', 'oeuf'],
    ],
];

// Cherche dans ../assets une image dont le nom contient un des mots-clés
function trouverImage(array $mots): ?string {
    $fichiers = glob(__DIR__ . '/../assets/*.{jpg,jpeg,png,webp,gif,avif,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
    foreach ($fichiers as $f) {
        $nom = strtolower(basename($f));
        $nom = strtr($nom, ['é' => 'e', 'è' => 'e', 'œ' => 'oe']);
        foreach ($mots as $mot) {
            if (strpos($nom, $mot) !== false) {
                return '../assets/' . rawurlencode(basename($f));
            }
        }
    }
    return null;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nos fournisseurs – Crêperie de l'Île de Ré</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <style>
    /* Fournisseurs – à déplacer dans style.css si vous le souhaitez */
    .fournisseurs { padding-block: 2.5rem; }
    .fournisseur { overflow: hidden; padding: 0; }
    .fournisseur .photo { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; }
    .fournisseur .photo-vide { display: flex; align-items: center; justify-content: center; aspect-ratio: 4 / 3; background: rgba(0,0,0,.05); font-family: 'Lora', serif; opacity: .6; }
    .fournisseur .contenu { padding: 1.25rem 1.5rem 1.5rem; }
    .fournisseur .produit { font-size: .8rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; opacity: .7; margin: 0 0 .25rem; }
    .fournisseur .lieu { font-size: .9rem; opacity: .75; margin: 0 0 .75rem; }
  </style>
</head>
<body>

  <!-- En-tête -->
  <header>
    <div class="conteneur entete">
      <a href="../index.php" class="logo">Crêpe - Riz</a>
      <nav>
        <ul>
          <li><a href="../index.php">Accueil</a></li>
          <li><a href="nosValeurs.php">Nos valeurs</a></li>
          <li><a href="fournisseurs.php" class="actif">Fournisseurs</a></li>
          <li><a href="phototeque_view.php">Photothèque</a></li>
          <li><a href="carte.html">La carte</a></li>
          <li><a href="menu-du-jour.html">Menu du jour</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <a href="reservation.html" class="bouton">Réserver</a>
    </div>
  </header>

  <main>
    <!-- Bannière -->
    <section class="banniere">
      <h1>Nos fournisseurs</h1>
      <p>Des producteurs de confiance, proches de l'île, qui font la qualité de chaque galette et de chaque crêpe.</p>
    </section>

    <!-- Introduction -->
    <section class="intro">
      <p>Nous choisissons nos partenaires pour leur sérieux et leur passion. Voici les trois producteurs qui nous accompagnent chaque jour&nbsp;: le blé, le lait et les œufs.</p>
    </section>

    <!-- Fournisseurs -->
    <section class="conteneur valeurs fournisseurs">
      <?php foreach ($fournisseurs as $f):
        $img = trouverImage($f['mots']);
      ?>
      <article class="carte fournisseur">
        <?php if ($img): ?>
          <img class="photo" src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($f['produit'] . ' – ' . $f['nom']) ?>" loading="lazy">
        <?php else: ?>
          <div class="photo-vide"><?= htmlspecialchars($f['produit']) ?></div>
        <?php endif; ?>
        <div class="contenu">
          <p class="produit"><?= htmlspecialchars($f['produit']) ?></p>
          <h3><?= htmlspecialchars($f['nom']) ?></h3>
          <p class="lieu"><?= htmlspecialchars($f['lieu']) ?></p>
          <p><?= htmlspecialchars($f['texte']) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </section>

    <!-- Citation -->
    <section class="citation">
      <blockquote>« Derrière chaque galette, il y a des mains qui cultivent, qui traient et qui récoltent. »</blockquote>
      <cite>— L'équipe de la crêperie</cite>
    </section>

    <!-- Appel à l'action -->
    <section class="cta">
      <h2>Venez goûter le résultat</h2>
      <p>Réservez votre table en terrasse et savourez des produits d'ici.</p>
      <a href="reservation.html" class="bouton">Réserver une table</a>
    </section>
  </main>

  <!-- Pied de page -->
  <footer>
    <div class="conteneur pied">
      <div>
        <h4>Crêpe-Riz</h4>
        <p>3 rue Charles de Gaulle<br>17 – Île de Ré</p>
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
    <p class="copyright">© <?php echo date('Y'); ?> Crêpe - Riz · <a href="mentions-legales.html">Mentions légales</a></p>
  </footer>

</body>
</html>