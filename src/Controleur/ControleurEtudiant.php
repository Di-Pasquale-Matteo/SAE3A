<?php
namespace App\Jicursum\Controleur;
use App\Jicursum\Modele\Repository\EcoleRepository;
use App\Jicursum\Modele\Repository\EtudiantRepository;

class ControleurEtudiant extends ControleurUtilisateur
{
    public static function afficherDemandesAcces() : void {
        if (!isset($_GET['loginEtudiant']))
            self::afficherErreur('Pas de login d\'étudiant fournis');
        else {
            if ((new EtudiantRepository())->recupererParClePrimaire($_GET['loginEtudiant']) != null) {
                $ecoles = (new EtudiantRepository())->recupererDemandesEtudiant($_GET['loginEtudiant']);
                self::afficherVueGenerale(["loginEtudiant" => $_GET['loginEtudiant'], "ecoles" => $ecoles, "titre" => "Liste des demandes d'accès", "cheminCorpsVue" => "etudiant/demandesAcces.php"]);
            } else self::afficherErreur("Pas d'étudiant de ce login");
        }
    }

    public static function afficherGestionDemandeAcces() : void {
        if (!isset($_GET['loginEtudiant']) or !isset($_GET['loginEcole'])) {
            ControleurEtudiant::afficherErreur('Pas de login d\'étudiant ou/et d\'école fournis');
        }
        else{
            $ecole = (new EcoleRepository())->recupererEcoleParLogin($_GET['loginEcole']);
            if ($ecole != NULL) {
                ControleurEtudiant::afficherVue('vueGenerale.php', ["loginEtudiant"=>$_GET['loginEtudiant'],"ecole" => $ecole, "titre"=>"Gestion des demandes d'accès", "cheminCorpsVue" => "etudiant/gestionDemandeAcces.php"]);
            }
            else{
                ControleurEtudiant::afficherVue('vueGenerale.php',["titre"=>"Erreur de login","cheminCorpsVue" => "etudiant/erreur.php","messageErreur"=>$_GET['loginEtudiant']]);
            }
        }
    }

    public static function accepterDemandeAcces() : void
    {
        if (!isset($_GET['loginEtudiant']) or !isset($_GET['loginEcole'])) {
            ControleurEtudiant::afficherErreur('Pas de login d\'étudiant ou/et d\'école fournis');
        }
        else {
            $loginEtudiant = $_GET['loginEtudiant'];
            $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginEtudiant);
            $loginEcole = $_GET['loginEcole'];
            $ecole = (new EcoleRepository())->recupererEcoleParLogin($loginEcole);
            if ($etudiant != NULL & $ecole != NULL) {
                if (EtudiantRepository::accepterDemandeAccesProfil($etudiant, $ecole)) {
                    $ecoles = (new EtudiantRepository())->recupererDemandesEtudiant($loginEtudiant);
                    self::afficherVue("vueGenerale.php", ["ecole" => $ecole, "loginEtudiant" => $loginEtudiant, "ecoles" => $ecoles, "titre" => "Liste des demandes d'accès", "cheminCorpsVue" => "etudiant/demandeAccesAcceptee.php"]);
                } else
                    self::afficherErreur("Pas de demande de cette école");
            } else
                self::afficherErreur("Pas de demande de cette école et/ou pour cet etudiant");
        }
    }
    public static function refuserDemandeAcces() : void
    {
        if (!isset($_GET['loginEtudiant']) or !isset($_GET['loginEcole'])) {
            ControleurEtudiant::afficherErreur('Pas de login d\'étudiant ou/et d\'école fournis');
        }
        else {
            $loginEtudiant = $_GET['loginEtudiant'];
            $etudiant = (new EtudiantRepository())->recupererParClePrimaire($loginEtudiant);
            $loginEcole = $_GET['loginEcole'];
            $ecole = (new EcoleRepository())->recupererEcoleParLogin($loginEcole);
            if ($etudiant != NULL & $ecole != NULL) {
                if (EtudiantRepository::refuserDemandeAccesProfil($etudiant, $ecole)) {
                    $ecoles = (new EtudiantRepository())->recupererDemandesEtudiant($loginEtudiant);
                    ControleurEtudiant::afficherVueGenerale(["ecole" => $ecole, "loginEtudiant" => $loginEtudiant, "ecoles" => $ecoles, "titre" => "Liste des demandes d'accès", "cheminCorpsVue" => "etudiant/demandeAccesRefusee.php"]);
                } else
                    ControleurEtudiant::afficherErreur("Pas de demande de cette école");
            } else
                ControleurEtudiant::afficherErreur("Pas de demande de cette école et/ou pour cet étudiant");
        }
    }

}
