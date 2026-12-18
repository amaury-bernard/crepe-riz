<?php
/**
 * MODÈLE – Newsletter
 * Les abonnés sont enregistrés dans data/abonnes.json (pas de base de données).
 */
class Abonne
{
    private const FICHIER = __DIR__ . '/../data/abonnes.json';

    private string $email;
    private string $prenom;

    public function __construct(string $email = '', string $prenom = '')
    {
        $this->email  = mb_strtolower(trim($email));
        $this->prenom = trim($prenom);
    }

    /** @return array<string,string> erreurs (vide si tout est bon) */
    public function valider(): array
    {
        $erreurs = [];
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL) || mb_strlen($this->email) > 254) {
            $erreurs['email'] = 'Merci d\'indiquer une adresse e-mail valide.';
        }
        if (mb_strlen($this->prenom) > 40) {
            $erreurs['prenom'] = 'Votre prénom ne doit pas dépasser 40 caractères.';
        }
        return $erreurs;
    }

    public function estDejaInscrit(): bool
    {
        foreach (self::lireTous() as $abonne) {
            if ($abonne['email'] === $this->email) {
                return true;
            }
        }
        return false;
    }

    public function enregistrer(): bool
    {
        $abonnes   = self::lireTous();
        $abonnes[] = [
            'email'  => $this->email,
            'prenom' => $this->prenom,
            'date'   => date('Y-m-d H:i:s'),
        ];

        if (!is_dir(dirname(self::FICHIER))) {
            mkdir(dirname(self::FICHIER), 0755, true);
        }
        $json = json_encode($abonnes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents(self::FICHIER, $json, LOCK_EX) !== false;
    }

    /** @return array<int,array{email:string,prenom:string,date:string}> */
    public static function lireTous(): array
    {
        if (!is_file(self::FICHIER)) {
            return [];
        }
        $donnees = json_decode((string) file_get_contents(self::FICHIER), true);
        return is_array($donnees) ? $donnees : [];
    }
}

class Newsletter
{
    /** Dernières lettres envoyées (exemples) */
    public static function getLettres(): array
    {
        return [
            [
                'date'   => 'Décembre 2026',
                'titre'  => 'Les galettes de l\'hiver',
                'resume' => 'Châtaigne, poireaux fondants et andouille : la carte passe en mode hiver. Et un mot sur nos horaires des fêtes.',
            ],
            [
                'date'   => 'Novembre 2026',
                'titre'  => 'Rencontre avec notre meunier',
                'resume' => 'D\'où vient notre farine de sarrasin ? Visite du moulin qui nous fournit depuis l\'ouverture.',
            ],
            [
                'date'   => 'Octobre 2026',
                'titre'  => 'Fin de saison sur la terrasse',
                'resume' => 'Merci pour cet été ! Retour en photos sur la saison et annonce de nos soirées crêpes du vendredi.',
            ],
        ];
    }
}
