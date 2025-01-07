<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Exceptions\NotConnectedException;
use App\Jicursum\Exceptions\UnallowedException;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;

class ControleurProfesseur extends ControleurUtilisateur
{

    /**
     * @throws UnallowedException
     */
    private static function estPasProfesseur(): void {
        if (ConnexionUtilisateur::getTypeUtilisateurConnecte() != "professeur"){
            throw new UnallowedException("Vous n'êtes pas un professeur");
        }
    }

    public static function afficherVueParDefaut(): void
    {
        try {
            self::personneConnecte();
            self::estPasProfesseur();
        } catch (NotConnectedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("authentification", "utilisateur");
        } catch (UnallowedException $e) {
            MessageFlash::ajouter('warning', $e->getMessage());
            self::redirectionVersActionURL("afficherVueParDefaut",ConnexionUtilisateur::getTypeUtilisateurConnecte());
        }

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