<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Lib\Email;

class ControleurUtilisateurAvecEmail extends ControleurUtilisateur{

    public static function validerEmail(): void{
        if (!isset($_REQUEST["login"]) || !isset($_REQUEST["nonce"])){
            self::afficherErreur("Données incomplète");
            return;
        }
        $login = $_REQUEST["login"];
        if (!Email::traiterEmailValidation($login,$_REQUEST["nonce"])){
            self::afficherErreur("erreur dans le traitement du mail");
            return;
        }
        ControleurUtilisateur::afficherVueParDefaut();
    }


}