<?php
/**
 * MODÈLE – Livre d'or
 *
 * Représente un avis laissé par un client.
 * Pas de base de données : l'enregistrement est simulé.
 */
class Avis
{
    public const NOM_MIN     = 2;
    public const NOM_MAX     = 60;
    public const MESSAGE_MIN = 10;
    public const MESSAGE_MAX = 500;

    private string $nom;
    private int $note;
    private string $message;

    public function __construct(string $nom = '', int $note = 0, string $message = '')
    {
        $this->nom     = trim($nom);
        $this->note    = $note;
        $this->message = trim($message);
    }

    public function getNom(): string     { return $this->nom; }
    public function getNote(): int       { return $this->note; }
    public function getMessage(): string { return $this->message; }

    /**
     * Vérifie les données de l'avis.
     * @return array<string,string> Tableau des erreurs (vide si tout est valide)
     */
    public function valider(): array
    {
        $erreurs = [];

        $longueurNom = mb_strlen($this->nom);
        if ($longueurNom < self::NOM_MIN || $longueurNom > self::NOM_MAX) {
            $erreurs['nom'] = 'Merci d\'indiquer votre prénom ou nom (' . self::NOM_MIN . ' à ' . self::NOM_MAX . ' caractères).';
        }

        if ($this->note < 1 || $this->note > 5) {
            $erreurs['note'] = 'Merci de choisir une note entre 1 et 5 étoiles.';
        }

        $longueurMessage = mb_strlen($this->message);
        if ($longueurMessage < self::MESSAGE_MIN || $longueurMessage > self::MESSAGE_MAX) {
            $erreurs['message'] = 'Votre message doit contenir entre ' . self::MESSAGE_MIN . ' et ' . self::MESSAGE_MAX . ' caractères.';
        }

        return $erreurs;
    }

    /**
     * Enregistrement SIMULÉ : rien n'est stocké nulle part.
     * Renvoie simplement « true » pour faire croire que l'avis est envoyé.
     * (À remplacer par une insertion en base de données le jour où elle existera.)
     */
    public function enregistrer(): bool
    {
        return count($this->valider()) === 0;
    }

    /**
     * Quelques avis fictifs pour que la page ressemble à un vrai livre d'or.
     * @return array<int,array{nom:string,note:int,message:string,date:string}>
     */
    public static function getExemples(): array
    {
        return [
            [
                'nom'     => 'Camille',
                'note'    => 5,
                'message' => 'Une galette complète parfaite, croustillante à souhait, et la terrasse au soleil était un vrai bonheur. On reviendra !',
                'date'    => 'Août 2026',
            ],
            [
                'nom'     => 'Julien & Sophie',
                'note'    => 5,
                'message' => 'Le caramel au beurre salé est une merveille. Accueil adorable et service rapide malgré la foule.',
                'date'    => 'Juillet 2026',
            ],
            [
                'nom'     => 'Famille Moreau',
                'note'    => 4,
                'message' => 'Très bon moment en famille, les enfants ont adoré les crêpes. Un peu d\'attente le midi, mais ça en valait la peine.',
                'date'    => 'Juin 2026',
            ],
        ];
    }
}
