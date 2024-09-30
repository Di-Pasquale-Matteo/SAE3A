<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Ecole;

class EcoleRepository{

    public static function supprimerDemande(Ecole $ecole): void
    {
        $sql ="DELETE FROM CompteEnAttente WHERE loginCompteAttente= :login";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array("login"=>$ecole->getLogin());

        $pdoStatement->execute($values);
    }

}