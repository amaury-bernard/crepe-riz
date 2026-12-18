<?php
/**
 * MODÈLE – Photothèque
 *
 * Liste automatiquement les photos du dossier assets/photos/ (pas de base de données).
 * Pour ajouter une photo, il suffit de la déposer dans assets/photos/.
 */
class Phototeque
{
    /** Dossier des photos, vu depuis le serveur (chemin disque) */
    private const DOSSIER_DISQUE = __DIR__ . '/../assets/photos/';

    /** Dossier des photos, vu depuis le navigateur (relatif à index.php) */
    private const DOSSIER_WEB = 'assets/photos/';

    /** Fichiers du dossier qui ne sont pas des photos de la galerie */
    private const EXCLUS = ['LogoCrepeRiz.jpeg', 'LogoCrepeRizRond.png'];

    /**
     * @return array<int,array{src:string,legende:string,largeur:int,hauteur:int}>
     */
    public static function getPhotos(): array
    {
        $fichiers = glob(self::DOSSIER_DISQUE . '*.{jpg,jpeg,png,webp,gif,avif,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
        natcasesort($fichiers);

        $photos = [];
        foreach ($fichiers as $chemin) {
            $nom = basename($chemin);
            if (in_array($nom, self::EXCLUS, true)) {
                continue;
            }
            $taille   = @getimagesize($chemin) ?: [4, 3];
            $photos[] = [
                'src'     => self::DOSSIER_WEB . rawurlencode($nom),
                'legende' => self::legende($nom),
                'largeur' => (int) $taille[0],
                'hauteur' => (int) $taille[1],
            ];
        }
        return $photos;
    }

    /** "galette-complete_01.jpg" => "Galette complete 01" */
    private static function legende(string $fichier): string
    {
        $nom = trim(preg_replace('/[-_]+/', ' ', pathinfo($fichier, PATHINFO_FILENAME)));
        return 'Photo ' . mb_strtoupper(mb_substr($nom, 0, 1)) . mb_substr($nom, 1);
    }
}