<?php

namespace App\Jicursum\Modele\UtilisateurRepository\Repository;


use App\Jicursum\Modele\UtilisateurDataObject\DataObject\Ecole;
use App\Jicursum\Modele\UtilisateurDataObject\Utilisateur;
use App\Jicursum\Modele\UtilisateurRepository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\UtilisateurRepository\UtilisateurRepository;

class EcoleRepository extends UtilisateurRepository{

    public static function recuperDemandesEcole(): void
    {
        UtilisateurRepository::recupererDemandesType("ecole");
    }

}