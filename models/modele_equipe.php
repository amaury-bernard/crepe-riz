<?php
/**
 * MODÈLE – Équipe
 *
 * Représente un membre de l'équipe de la crêperie.
 * Pas de base de données : les membres sont écrits ici (à remplacer par les vrais).
 */
class Membre
{
    public function __construct(
        private string $nom,
        private string $role,
        private string $description,
        private string $specialite,
        private string $photo = ''   // ex. 'assets/equipe/armelle.jpg' (vide = initiales affichées)
    ) {}

    public function getNom(): string         { return $this->nom; }
    public function getRole(): string        { return $this->role; }
    public function getDescription(): string { return $this->description; }
    public function getSpecialite(): string  { return $this->specialite; }
    public function getPhoto(): string       { return $this->photo; }

    /** Initiales affichées quand il n'y a pas de photo (ex. « Armelle Guérin » => « AG »). */
    public function getInitiales(): string
    {
        $mots = preg_split('/[\s-]+/', $this->nom);
        return mb_strtoupper(mb_substr($mots[0], 0, 1) . mb_substr(end($mots), 0, 1));
    }

    /** @return Membre[] */
    public static function getEquipe(): array
    {
        return [
            new Membre(
                'Armelle Guérin',
                'Fondatrice & crêpière en chef',
                'Née à Saint-Martin-de-Ré, Armelle a appris le geste du billig en Bretagne avant de revenir sur l\'île ouvrir sa crêperie. C\'est elle qui compose la carte et goûte chaque nouvelle recette.',
                'La complète œuf-jambon-emmental, bien dorée',
                'assets/equipe/armelle.jpg'
            ),
            new Membre(
                'Tanguy Le Gall',
                'Galettier',
                'Breton d\'origine, Tanguy prépare la pâte de sarrasin chaque matin et surveille la cuisson des galettes. Il aime les garnitures de saison et les produits des producteurs voisins.',
                'La galette aux poireaux de l\'île et saumon fumé',
                'assets/equipe/tanguy.jpg'
            ),
            new Membre(
                'Joséphine Mercier',
                'Pâtissière',
                'Joséphine fait mijoter le caramel au beurre salé, monte la chantilly et prépare les compotes. Elle invente aussi la crêpe du mois, très attendue des habitués.',
                'La crêpe caramel beurre salé et fleur de sel',
                'assets/equipe/josephine.jpg'
            ),
            new Membre(
                'Maël Bertin',
                'Responsable de salle',
                'Maël accueille chaque table avec le sourire, conseille les cidres et s\'occupe des réservations. Pour lui, un bon repas commence dès que l\'on s\'assoit en terrasse.',
                'Un cidre brut bien frais avec une galette de saison',
                'assets/equipe/mael.jpg'
            ),
            new Membre(
                'Ronan Cadoret',
                'Second de cuisine',
                'Ancien marin-pêcheur de La Rochelle, Ronan a troqué le chalut pour le billig. Il prépare les soupes, les fonds de sauce et les garnitures, et connaît chaque producteur de l\'île par son prénom.',
                'La galette aux sardines grillées',
                'assets/equipe/ronan.jpg'
            ),
        ];
    }
}
