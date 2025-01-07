<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;

class ControleurProfesseur extends ControleurUtilisateur
{

    private static function estPasProfesseur(): bool {
        $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
        if ($type != "professeur"){
            MessageFlash::ajouter('warning', "Vous n'êtes pas professeur");
            self::redirectionVersActionURL("afficherVueParDefaut",$type);
            return true;
        }
        return false;
    }

    public static function afficherVueParDefaut(): void
    {
        self::personneConnecte();
        self::estPasProfesseur();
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