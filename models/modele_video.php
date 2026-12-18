<?php
/**
 * MODÈLE – Vidéo de présentation (page d'accueil)
 *
 * Liste les vidéos MP4 du dossier assets/video/, dans l'ordre de leur nom.
 * Pour faire un « montage », il suffit de déposer plusieurs clips courts :
 *   presentation-1.mp4, presentation-2.mp4, presentation-3.mp4...
 * Ils seront joués l'un après l'autre, en boucle.
 */
class VideoPresentation
{
    private const DOSSIER_DISQUE = __DIR__ . '/../assets/video/';
    private const DOSSIER_WEB    = 'assets/video/';

    /** @return string[] chemins web des vidéos, dans l'ordre */
    public static function getClips(): array
    {
        $fichiers = glob(self::DOSSIER_DISQUE . '*.{mp4,MP4}', GLOB_BRACE) ?: [];
        natcasesort($fichiers);

        $clips = [];
        foreach ($fichiers as $chemin) {
            $clips[] = self::DOSSIER_WEB . rawurlencode(basename($chemin));
        }
        return $clips;
    }

    /** Image affichée avant le chargement de la vidéo (facultative : assets/video/affiche.jpg) */
    public static function getAffiche(): string
    {
        return is_file(self::DOSSIER_DISQUE . 'affiche.jpg') ? self::DOSSIER_WEB . 'affiche.jpg' : '';
    }
}
