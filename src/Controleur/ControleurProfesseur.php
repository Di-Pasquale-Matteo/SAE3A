<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Controleur\ControleurUtilisateur;

class ControleurProfesseur extends ControleurUtilisateur
{
    public static function afficherVueParDefaut(): void
    {
        self::afficherListe();
    }

    public static function getBoutonsNav(): array
    {
        return array(
            "Liste des étudiants" => "afficherListe",
            "Liste des agrégations" => "afficherListeAgregation"
        );
    }
}