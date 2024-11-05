<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\Email;
use App\Jicursum\Lib\MessageFlash;

class ControleurUtilisateurAvecEmail extends ControleurUtilisateur{

    public static function validerEmail(): void{
        if (!isset($_REQUEST["login"]) || !isset($_REQUEST["nonce"])){
            MessageFlash::ajouter('warning', "Données incomplète");
            ControleurUtilisateur::redirectionVersActionURL("authentification","utilisateur");
        }
        $login = $_REQUEST["login"];
        if (!Email::traiterEmailValidation($login,$_REQUEST["nonce"])){
            MessageFlash::ajouter('warning', "Erreur dans le traitement du mail");
            ControleurUtilisateur::redirectionVersActionURL("authentification","utilisateur");
        }
        ControleurUtilisateur::afficherVueParDefaut();
    }


}