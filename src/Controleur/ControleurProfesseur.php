<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Controleur\ControleurUtilisateur;

class ControleurProfesseur extends ControleurUtilisateur
{
    public static function afficherVueParDefaut(): void
    {
        self::afficherListe();
    }

    public static function getNomControleur(): string
    {
        return 'professeur';
    }

    public static function getBoutonsNav(): array
    {
        return [
            "Liste des étudiants" => "afficherListe",
            "Liste des agrégations" => "afficherListeAgregation"
        ];
    }
}