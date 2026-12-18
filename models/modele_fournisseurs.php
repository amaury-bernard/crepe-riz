<?php
/**
 * MODÈLE – Fournisseurs
 *
 * Liste des producteurs de la crêperie (pas de base de données : écrite ici).
 * La photo de chaque fournisseur est cherchée automatiquement dans assets/
 * grâce à des mots-clés dans le nom du fichier (ex. ble.jpg, lait.jpg, oeufs.jpg).
 */
class Fournisseur
{
    /** Dossier des images, vu depuis le serveur (chemin disque) */
    private const DOSSIER_DISQUE = __DIR__ . '/../assets/';

    /** Dossier des images, vu depuis le navigateur (relatif à index.php) */
    private const DOSSIER_WEB = 'assets/';

    // ===== À MODIFIER : informations des fournisseurs =====
    // "mots" = mots-clés cherchés dans le nom des fichiers du dossier assets/
    // "lieu" est facultatif (ex. 'Loix, Île de Ré')
    private const FOURNISSEURS = [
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

    /**
     * @return array<int,array{produit:string,nom:string,texte:string,lieu:string,image:?string}>
     */
    public static function getFournisseurs(): array
    {
        $liste = [];
        foreach (self::FOURNISSEURS as $f) {
            $liste[] = [
                'produit' => $f['produit'],
                'nom'     => $f['nom'],
                'texte'   => $f['texte'],
                'lieu'    => $f['lieu'] ?? '',
                'image'   => self::trouverImage($f['mots']),
            ];
        }
        return $liste;
    }

    /** Cherche dans assets/ une image dont le nom contient un des mots-clés */
    private static function trouverImage(array $mots): ?string
    {
        $fichiers = glob(self::DOSSIER_DISQUE . '*.{jpg,jpeg,png,webp,gif,avif,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
        foreach ($fichiers as $chemin) {
            $nom = strtr(mb_strtolower(basename($chemin)), ['é' => 'e', 'è' => 'e', 'œ' => 'oe']);
            foreach ($mots as $mot) {
                if (strpos($nom, $mot) !== false) {
                    return self::DOSSIER_WEB . rawurlencode(basename($chemin));
                }
            }
        }
        return null;
    }
}
