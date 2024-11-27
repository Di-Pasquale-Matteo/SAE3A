<?php
namespace App\Jicursum\Lib;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Modele\HTTP\Session;

class ConnexionUtilisateur
{

    private static string $loginConnexion = "utilisateurConnecte";
    private static string $typeConnexion = "typeUtilisateur";

    /** @var String[] $autorisationsAccesCompteEtudiants */
    private static ?array $autorisationsAccesCompteEtudiants = null;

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
        if (!self::estConnecte()) {
            MessageFlash::ajouter("info","Session expiré");
            ControleurUtilisateur::redirectionVersActionURL("authentification","utilisateur");
        }
        return Session::getInstance()->lire(self::$loginConnexion);
    }

    public static function getTypeUtilisateurConnecte(): ?string
    {
        return Session::getInstance()->lire(self::$typeConnexion);
    }

    /** @var String[] $tableauLoginsEtudiant */
    public static function setAutorisationsAccesCompteEtudiants(array $tableauLoginsEtudiant): void{
        self::$autorisationsAccesCompteEtudiants = $tableauLoginsEtudiant;
    }
    public static function possedeAutorisation(String $loginEtudiant):bool {
        if (self::getTypeUtilisateurConnecte() != 'ecole'){
            return true;
        }
        return in_array($loginEtudiant, self::$autorisationsAccesCompteEtudiants);
    }

    public static function isSetAutorisationsAccesCompteEtudiants(): bool{
        return self::$autorisationsAccesCompteEtudiants != null;
    }

    public static function setColonneAffiche(array $tableauColonneAffiche): void{
        Session::getInstance()->enregistrer('colonneAffiche', $tableauColonneAffiche);
    }

    public static function aColonneAffiche(): bool {
        return Session::getInstance()->contient('colonneAffiche');
    }

    public static function getColonneAffiche(): array{
        return Session::getInstance()->lire('colonneAffiche');
    }
}

