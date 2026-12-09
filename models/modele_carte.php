<?php
/**
 * MODÈLE – La carte
 *
 * Décrit les documents PDF de la carte (plats et boissons).
 * Pas de base de données : la liste est écrite ici. Pour mettre la carte à jour,
 * il suffit de remplacer le fichier PDF dans assets/pdf/ (même nom).
 */
class Carte
{
    /** Dossier des PDF, vu depuis le serveur (chemin disque) */
    private const DOSSIER_DISQUE = __DIR__ . '/../assets/pdf/';

    /** Dossier des PDF, vu depuis le navigateur (relatif au contrôleur) */
    private const DOSSIER_WEB = '../assets/pdf/';

    /**
     * Liste des documents proposés, indexés par un identifiant court (utilisé dans l'URL).
     * @var array<string,array{titre:string,description:string,fichier:string,icone:string}>
     */
    private const DOCUMENTS = [
        'carte' => [
            'titre'       => 'La carte',
            'description' => 'Nos galettes de sarrasin, nos crêpes sucrées au froment et nos menus.',
            'fichier'     => 'carte.pdf',
            'icone'       => 'assiette',
        ],
        'boissons' => [
            'titre'       => 'Les boissons',
            'description' => 'Cidres fermiers, vins de l\'île, softs artisanaux et boissons chaudes.',
            'fichier'     => 'boissons.pdf',
            'icone'       => 'verre',
        ],
    ];

    /** Identifiant affiché par défaut dans la visionneuse */
    public const PAR_DEFAUT = 'carte';

    /**
     * Renvoie tous les documents, enrichis des infos du fichier (existence, taille, date).
     * @return array<string,array<string,mixed>>
     */
    public static function getDocuments(): array
    {
        $documents = [];
        foreach (self::DOCUMENTS as $id => $doc) {
            $chemin = self::DOSSIER_DISQUE . $doc['fichier'];
            $existe = is_file($chemin);

            $documents[$id] = $doc + [
                'id'     => $id,
                'url'    => self::DOSSIER_WEB . rawurlencode($doc['fichier']),
                'existe' => $existe,
                'taille' => $existe ? self::formaterTaille((int) filesize($chemin)) : null,
                'majLe'  => $existe ? date('d/m/Y', (int) filemtime($chemin)) : null,
            ];
        }
        return $documents;
    }

    /** Vérifie qu'un identifiant reçu dans l'URL correspond bien à un document connu */
    public static function existe(string $id): bool
    {
        return array_key_exists($id, self::DOCUMENTS);
    }

    /** 153 600 octets => « 150 Ko » */
    private static function formaterTaille(int $octets): string
    {
        if ($octets >= 1048576) {
            return number_format($octets / 1048576, 1, ',', ' ') . ' Mo';
        }
        return max(1, (int) round($octets / 1024)) . ' Ko';
    }
}
