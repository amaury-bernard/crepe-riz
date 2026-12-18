<?php
/**
 * MODÈLE – Réservation de table
 * Les réservations sont enregistrées dans data/reservations.json (pas de base de données).
 */
class Reservation
{
    public const PERSONNES_MAX = 10;   // au-delà : demande de groupe via la page contact
    public const CAPACITE      = 40;   // couverts maximum par service
    public const JOURS_MAX     = 60;   // réservation possible jusqu'à 60 jours à l'avance

    public const CRENEAUX = [
        'midi' => ['12:00', '12:30', '13:00', '13:30'],
        'soir' => ['19:00', '19:30', '20:00', '20:30', '21:00'],
    ];

    private const FICHIER = __DIR__ . '/../data/reservations.json';

    private string $nom;
    private string $email;
    private string $telephone;
    private string $date;
    private string $heure;
    private int $personnes;
    private string $message;

    public function __construct(array $donnees)
    {
        $this->nom       = trim((string) ($donnees['nom'] ?? ''));
        $this->email     = mb_strtolower(trim((string) ($donnees['email'] ?? '')));
        $this->telephone = trim((string) ($donnees['telephone'] ?? ''));
        $this->date      = (string) ($donnees['date'] ?? '');
        $this->heure     = (string) ($donnees['heure'] ?? '');
        $this->personnes = (int) ($donnees['personnes'] ?? 0);
        $this->message   = trim((string) ($donnees['message'] ?? ''));
    }

    /** @return array<string,string> */
    public function valider(): array
    {
        $erreurs = [];

        if (mb_strlen($this->nom) < 2 || mb_strlen($this->nom) > 60) {
            $erreurs['nom'] = 'Merci d\'indiquer votre nom (2 à 60 caractères).';
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Merci d\'indiquer une adresse e-mail valide.';
        }
        if (!preg_match('/^\+?[0-9 .\-]{10,20}$/', $this->telephone)) {
            $erreurs['telephone'] = 'Merci d\'indiquer un numéro valide (ex. 06 12 34 56 78).';
        }

        $jour = DateTime::createFromFormat('!Y-m-d', $this->date);
        $aujourdhui = new DateTime('today');
        if (!$jour || $jour->format('Y-m-d') !== $this->date) {
            $erreurs['date'] = 'Merci de choisir une date.';
        } elseif ($jour < $aujourdhui) {
            $erreurs['date'] = 'Cette date est déjà passée.';
        } elseif ($jour > (clone $aujourdhui)->modify('+' . self::JOURS_MAX . ' days')) {
            $erreurs['date'] = 'Les réservations sont ouvertes ' . self::JOURS_MAX . ' jours à l\'avance.';
        } elseif (self::estFerme($jour)) {
            $erreurs['date'] = 'Nous sommes fermés le lundi de novembre à mars.';
        }

        $service = self::service($this->heure);
        if ($service === null) {
            $erreurs['heure'] = 'Merci de choisir un horaire.';
        } elseif (!isset($erreurs['date']) && $this->date === date('Y-m-d') && $this->heure <= date('H:i')) {
            $erreurs['heure'] = 'Cet horaire est déjà passé, choisissez-en un autre.';
        }

        if ($this->personnes < 1 || $this->personnes > self::PERSONNES_MAX) {
            $erreurs['personnes'] = 'Merci de choisir le nombre de personnes.';
        }
        if (mb_strlen($this->message) > 300) {
            $erreurs['message'] = 'Votre message ne doit pas dépasser 300 caractères.';
        }

        if (empty($erreurs) && self::placesRestantes($this->date, $service) < $this->personnes) {
            $erreurs['general'] = 'Désolé, ce service est complet pour ' . $this->personnes
                . ' personne(s). Essayez un autre jour ou l\'autre service.';
        }

        return $erreurs;
    }

    /** Enregistre la réservation et la renvoie (avec sa référence), ou null en cas d'erreur */
    public function enregistrer(): ?array
    {
        $reservation = [
            'ref'       => strtoupper(bin2hex(random_bytes(3))),
            'nom'       => $this->nom,
            'email'     => $this->email,
            'telephone' => $this->telephone,
            'date'      => $this->date,
            'heure'     => $this->heure,
            'personnes' => $this->personnes,
            'message'   => $this->message,
            'creee_le'  => date('Y-m-d H:i:s'),
        ];

        $toutes   = self::lireTous();
        $toutes[] = $reservation;

        if (!is_dir(dirname(self::FICHIER))) {
            mkdir(dirname(self::FICHIER), 0755, true);
        }
        $json = json_encode($toutes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents(self::FICHIER, $json, LOCK_EX) !== false ? $reservation : null;
    }

    public static function lireTous(): array
    {
        if (!is_file(self::FICHIER)) {
            return [];
        }
        $donnees = json_decode((string) file_get_contents(self::FICHIER), true);
        return is_array($donnees) ? $donnees : [];
    }

    public static function placesRestantes(string $date, string $service): int
    {
        $prises = 0;
        foreach (self::lireTous() as $r) {
            if ($r['date'] === $date && self::service($r['heure']) === $service) {
                $prises += (int) $r['personnes'];
            }
        }
        return self::CAPACITE - $prises;
    }

    /** « 12:30 » => « midi », « 20:00 » => « soir », sinon null */
    public static function service(string $heure): ?string
    {
        foreach (self::CRENEAUX as $service => $heures) {
            if (in_array($heure, $heures, true)) {
                return $service;
            }
        }
        return null;
    }

    /** Fermé le lundi hors saison (novembre à mars) */
    public static function estFerme(DateTime $jour): bool
    {
        return $jour->format('N') === '1' && in_array((int) $jour->format('n'), [11, 12, 1, 2, 3], true);
    }

    /** « 2026-12-24 » => « jeudi 24 décembre 2026 » */
    public static function dateEnFrancais(string $date): string
    {
        $jours = ['', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
        $mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        $t = strtotime($date);
        return $jours[date('N', $t)] . ' ' . date('j', $t) . ' ' . $mois[date('n', $t)] . ' ' . date('Y', $t);
    }
}
