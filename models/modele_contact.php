<?php
/**
 * MODÈLE – Contact
 *
 * Représente un message envoyé depuis le formulaire de contact,
 * et regroupe les informations de localisation de la crêperie.
 * Pas de base de données ni d'envoi d'e-mail : l'envoi est simulé.
 */
class MessageContact
{
    public const NOM_MIN     = 2;
    public const NOM_MAX     = 60;
    public const MESSAGE_MIN = 10;
    public const MESSAGE_MAX = 1000;

    /** Sujets proposés dans la liste déroulante (valeur => texte affiché) */
    public const SUJETS = [
        'reservation' => 'Réservation de groupe',
        'carte'       => 'Question sur la carte ou les allergènes',
        'evenement'   => 'Privatisation / événement',
        'autre'       => 'Autre demande',
    ];

    private string $nom;
    private string $email;
    private string $telephone;
    private string $sujet;
    private string $message;

    public function __construct(string $nom = '', string $email = '', string $telephone = '', string $sujet = '', string $message = '')
    {
        $this->nom       = trim($nom);
        $this->email     = trim($email);
        $this->telephone = trim($telephone);
        $this->sujet     = $sujet;
        $this->message   = trim($message);
    }

    /**
     * Vérifie les données du message.
     * @return array<string,string> Tableau des erreurs (vide si tout est valide)
     */
    public function valider(): array
    {
        $erreurs = [];

        $longueurNom = mb_strlen($this->nom);
        if ($longueurNom < self::NOM_MIN || $longueurNom > self::NOM_MAX) {
            $erreurs['nom'] = 'Merci d\'indiquer votre nom (' . self::NOM_MIN . ' à ' . self::NOM_MAX . ' caractères).';
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Merci d\'indiquer une adresse e-mail valide (ex. prenom@exemple.fr).';
        }

        // Téléphone facultatif : s'il est rempli, on accepte chiffres, espaces, points, tirets et « + »
        if ($this->telephone !== '' && !preg_match('/^\+?[0-9 .\-]{10,20}$/', $this->telephone)) {
            $erreurs['telephone'] = 'Ce numéro de téléphone ne semble pas valide (ex. 05 46 00 00 00).';
        }

        if (!array_key_exists($this->sujet, self::SUJETS)) {
            $erreurs['sujet'] = 'Merci de choisir le sujet de votre message.';
        }

        $longueurMessage = mb_strlen($this->message);
        if ($longueurMessage < self::MESSAGE_MIN || $longueurMessage > self::MESSAGE_MAX) {
            $erreurs['message'] = 'Votre message doit contenir entre ' . self::MESSAGE_MIN . ' et ' . self::MESSAGE_MAX . ' caractères.';
        }

        return $erreurs;
    }

    /**
     * Envoi SIMULÉ : rien n'est envoyé.
     * (À remplacer par un vrai envoi d'e-mail ou une insertion en base plus tard.)
     */
    public function envoyer(): bool
    {
        return count($this->valider()) === 0;
    }

    /**
     * Coordonnées et localisation de la crêperie.
     * ⚠ Adresse et position d'exemple (port de Saint-Martin-de-Ré) : à remplacer par les vraies.
     * @return array<string,mixed>
     */
    public static function getCoordonnees(): array
    {
        $latitude  = 46.2036;
        $longitude = -1.3667;

        return [
            'adresse'   => 'Quai du port',
            'ville'     => '17410 Saint-Martin-de-Ré',
            'telephone' => '05 46 00 00 00',
            'email'     => 'contact@crepe-riz.fr',
            'horaires'  => [
                'Tous les jours'       => '12h – 14h30 · 19h – 22h',
                'Hors saison (nov.–mars)' => 'Fermé le lundi',
            ],
            // Carte OpenStreetMap intégrée (gratuite, sans clé)
            'carte'     => 'https://www.openstreetmap.org/export/embed.html?bbox='
                           . ($longitude - 0.012) . '%2C' . ($latitude - 0.006) . '%2C'
                           . ($longitude + 0.012) . '%2C' . ($latitude + 0.006)
                           . '&layer=mapnik&marker=' . $latitude . '%2C' . $longitude,
            // Lien d'itinéraire (ouvre Google Maps)
            'itineraire' => 'https://www.google.com/maps/dir/?api=1&destination=' . $latitude . ',' . $longitude,
        ];
    }
}
