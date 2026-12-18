<?php
/**
 * MODÈLE – Récompenses
 *
 * Distinctions et reconnaissances de la crêperie (guides, avis, labels).
 * Pas de base de données : la liste est écrite ici.
 * ⚠ Crêperie fictive (projet d'école) : distinctions d'exemple, à adapter.
 */
class Recompense
{
    /**
     * Liste des distinctions, de la plus récente à la plus ancienne.
     * - icone : 'livre' (guide), 'etoile' (avis), 'medaille' (prix), 'label' (label officiel)
     * - note  : facultative, ex. '4,7 / 5'
     * @var array<int,array<string,string>>
     */
    private const RECOMPENSES = [
        [
            'source'      => 'TripAdvisor',
            'titre'       => 'Travellers\' Choice',
            'annee'       => '2026',
            'icone'       => 'etoile',
            'note'        => '4,7 / 5',
            'detail'      => 'sur plus de 1 200 avis',
            'description' => 'Une distinction attribuée aux établissements qui reçoivent régulièrement d\'excellents avis de voyageurs. Merci à tous ceux qui ont pris le temps de nous écrire !',
        ],
        [
            'source'      => 'Petit Futé',
            'titre'       => 'Recommandé par le guide',
            'annee'       => '2026',
            'icone'       => 'livre',
            'note'        => '',
            'detail'      => 'Guide Île de Ré',
            'description' => '« Des galettes généreuses, une pâte fine et croustillante, et une terrasse où l\'on oublie l\'heure. » Une adresse saluée pour sa cuisine maison.',
        ],
        [
            'source'      => 'Le Guide du Routard',
            'titre'       => 'Sélectionné par le Routard',
            'annee'       => '2025',
            'icone'       => 'livre',
            'note'        => '',
            'detail'      => 'Charente-Maritime',
            'description' => 'Retenue pour son bon rapport qualité-prix, son accueil familial et ses produits locaux, de la fleur de sel de l\'île au cidre fermier.',
        ],
        [
            'source'      => 'Fête de la galette de Saint-Martin',
            'titre'       => '1er prix de la galette',
            'annee'       => '2025',
            'icone'       => 'medaille',
            'note'        => '',
            'detail'      => 'Concours des crêpiers de l\'île',
            'description' => 'Notre galette « La Rétaise » (fleur de sel, pommes de terre de l\'île, andouille) a remporté le vote du jury et celui du public.',
        ],
        [
            'source'      => 'Fait maison',
            'titre'       => 'Mention « Fait maison »',
            'annee'       => 'Depuis 2018',
            'icone'       => 'label',
            'note'        => '',
            'detail'      => 'Cuisiné sur place',
            'description' => 'Toutes nos pâtes, garnitures, sauces et desserts sont préparés dans notre cuisine à partir de produits bruts.',
        ],
    ];

    /** @return array<int,array<string,string>> */
    public static function getRecompenses(): array
    {
        return self::RECOMPENSES;
    }

    /**
     * Chiffres clés affichés en haut de la page.
     * @return array<int,array{valeur:string,texte:string}>
     */
    public static function getChiffres(): array
    {
        return [
            ['valeur' => '4,7 / 5',             'texte' => 'note moyenne sur TripAdvisor'],
            ['valeur' => '2',                   'texte' => 'guides de voyage nous recommandent'],
            ['valeur' => (string) count(self::RECOMPENSES), 'texte' => 'distinctions obtenues'],
        ];
    }
}
