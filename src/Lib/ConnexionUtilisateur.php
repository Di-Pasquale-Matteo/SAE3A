<?php
namespace App\Jicursum\Lib;

use App\Jicursum\Modele\HTTP\Session;

class ConnexionUtilisateur
{
    // L'utilisateur connecté sera enregistré en session associé à la clé suivante
    private static string $loginConnexion = "utilisateurConnecte";
    private static string $typeConnexion = "typeUtilisateur";

    public static function connecter(string $loginUtilisateur, String $type): void
    {
        Session::getInstance()->enregistrer(self::$loginConnexion, $loginUtilisateur);
        Session::getInstance()->enregistrer(self::$typeConnexion, $type);

    }

    public static function estConnecte(): bool
    {
        return Session::getInstance()->contient(self::$loginConnexion);
    }

    public static function deconnecter(): void
    {
        Session::getInstance()->detruire();
    }

    public static function getLoginUtilisateurConnecte(): ?string
    {
        return Session::getInstance()->lire(self::$loginConnexion);
    }

    public static function getTypeUtilisateurConnecte(): ?string
    {
        return Session::getInstance()->lire(self::$typeConnexion);
    }
}

