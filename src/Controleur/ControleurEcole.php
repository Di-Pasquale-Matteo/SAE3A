<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\Repository\EcoleRepository;

class ControleurEcole{

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    public static function creerDemandeDepuisFormulaire(): void
    {
        $nouvelleDemande = new Ecole($_GET['login'], $_GET['mdp']);
        EcoleRepository::creerDemande($nouvelleDemande);
        ControleurUtilisateur::authentification();
    }

    public static function afficherFormulaireCreationCompte(): void
    {
        self::afficherVue('vueGenerale.php', ["titre"=>"Demande de création de compte","cheminCorpsVue" => "ecole/formulaireCreationEcole.php"]);
    }

    public static function demanderAccesProfil(): void{
        EcoleRepository::demanderAccesProfil($_GET['loginEtudiant'], $_GET['loginEcole']);
        ControleurUtilisateur::afficherListe();
    }


}