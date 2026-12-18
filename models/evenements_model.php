<?php
/**
 * MODÈLE – Événements
 *
 * Événements FICTIFS de la crêperie (pas de base de données).
 * Pour ajouter un événement, copiez un bloc du tableau ci-dessous.
 *  - 'date'  : "AAAA-MM-JJ" pour un événement ponctuel, ou null pour un rendez-vous récurrent
 *  - 'recurrence' : texte affiché quand il n'y a pas de date (ex. "Tous les mardis")
 */
class Evenements
{
    private const MOIS = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

    private const LISTE = [
        [
            'date' => '2027-02-02', 'heure' => '12h – 22h', 'categorie' => 'Tradition',
            'titre' => 'La Chandeleur',
            'description' => 'Toute la journée, crêpes sucrées à volonté au billig et dégustation de caramel au beurre salé maison. Et on n\'oublie pas la pièce dans la main gauche !',
            'tarif' => 'Carte habituelle',
        ],
        [
            'date' => '2027-02-09', 'heure' => '19h – 22h', 'categorie' => 'Fête',
            'titre' => 'Soirée Mardi gras costumée',
            'description' => 'Venez déguisés ! Menu galette-crêpe à prix doux, concours du plus beau costume et surprise sucrée pour les enfants.',
            'tarif' => 'Menu 18 €',
        ],
        [
            'date' => '2027-02-14', 'heure' => '19h – 22h', 'categorie' => 'Soirée',
            'titre' => 'Dîner aux chandelles',
            'description' => 'Un menu en deux services pour deux, galette de sarrasin gourmande et crêpe flambée, servi à la lueur des bougies.',
            'tarif' => '32 € le duo',
        ],
        [
            'date' => '2027-03-28', 'heure' => '11h30 – 15h', 'categorie' => 'Brunch',
            'titre' => 'Brunch de Pâques',
            'description' => 'Galettes, crêpes, œufs de producteurs et chocolat chaud pour fêter Pâques en famille, avec une chasse aux œufs pour les petits.',
            'tarif' => 'Adulte 24 € · Enfant 12 €',
        ],
        [
            'date' => '2027-06-21', 'heure' => '19h – 23h', 'categorie' => 'Musique',
            'titre' => 'Fête de la musique en terrasse',
            'description' => 'Un duo guitare-voix accompagne vos galettes face à l\'océan. Ambiance estivale garantie, cidre bien frais en main.',
            'tarif' => 'Entrée libre',
        ],
        [
            'date' => '2027-07-14', 'heure' => '18h – 22h', 'categorie' => 'Dégustation',
            'titre' => 'Accords cidres & fleur de sel',
            'description' => 'Découvrez une sélection de cidres artisanaux et de beurres salés à la fleur de sel de l\'île, accompagnés de petites galettes à partager.',
            'tarif' => '15 € · sur réservation',
        ],
        [
            'date' => null, 'recurrence' => 'Tous les mercredis des vacances', 'heure' => '15h – 17h', 'categorie' => 'Atelier',
            'titre' => 'Atelier crêpes pour les enfants',
            'description' => 'Les petits gourmands apprennent à préparer la pâte, étaler la crêpe sur le billig et la garnir à leur goût. Ils repartent avec leur création !',
            'tarif' => '10 € par enfant · dès 5 ans',
        ],
        [
            'date' => null, 'recurrence' => 'Un dimanche par mois', 'heure' => '10h – 12h', 'categorie' => 'Atelier',
            'titre' => 'Initiation à la galette de sarrasin',
            'description' => 'Notre crêpier partage ses gestes : préparation de la pâte, réglage du billig, pliage de la galette. Dégustation à la fin de l\'atelier.',
            'tarif' => '25 € · places limitées',
        ],
    ];

    /**
     * Événements à venir (ponctuels non passés + récurrents), prêts pour l'affichage.
     * @return array<int,array<string,mixed>>
     */
    public static function getEvenements(): array
    {
        $aujourdhui = date('Y-m-d');
        $ponctuels = [];
        $recurrents = [];

        foreach (self::LISTE as $e) {
            if ($e['date'] === null) {
                $e['jour'] = '';
                $e['mois'] = 'Récurrent';
                $e['quand'] = $e['recurrence'];
                $recurrents[] = $e;
                continue;
            }
            if ($e['date'] < $aujourdhui) {
                continue;
            }
            $t = strtotime($e['date']);
            $e['jour'] = date('j', $t);
            $e['mois'] = self::MOIS[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
            $e['quand'] = $e['heure'];
            $ponctuels[] = $e;
        }

        usort($ponctuels, fn($a, $b) => strcmp($a['date'], $b['date']));
        return array_merge($ponctuels, $recurrents);
    }
}