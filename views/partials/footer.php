<?php
/**
 * PIED DE PAGE COMMUN à toutes les pages
 * (les balises </body> et </html> restent dans chaque page, après ses éventuels scripts)
 */
?>
  <!-- Pied de page -->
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
      <div>
        <h4>Newsletter</h4>
        <form class="form-pied" method="post" action="index.php?page=newsletter#inscription">
          <label for="email-pied" class="cache">Votre adresse e-mail</label>
          <input type="email" id="email-pied" name="email" placeholder="Votre e-mail" required>
          <button type="submit" class="bouton">OK</button>
        </form>
        <p><a href="index.php?page=newsletter">En savoir plus</a></p>
      </div>
    </div>
    <p class="copyright">© <?= date('Y') ?> Crêpe Riz · <a href="index.php?page=mentions">Mentions légales</a></p>
  </footer>
