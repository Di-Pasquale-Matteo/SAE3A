<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\DataObject\UtilisateurAvecEmail;

abstract class UtilisateurAvecEmailRepository extends UtilisateurRepository{

    /** @var UtilisateurAvecEmail $utilisateurAvecEmail */
    public function ajouter(Utilisateur $utilisateurAvecEmail): void
    {
        $sql = "INSERT INTO UtilisateurAvecMail (loginUtilisateurEmail, emailUtilisateur, emailAValiderUtilisateur, nonceUtilisateur)
                VALUES :loginUtilisateurEmail, :emailUtilisateur, :emailAValiderUtilisateur, :nonceUtilisateur";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            "loginUtilisateurEmail" => $utilisateurAvecEmail->getLogin(),
            "emailUtilisateurEmail" => $utilisateurAvecEmail->getEmail(),
            "emailAValiderUtilisateur" => $utilisateurAvecEmail->getEmailAValider(),
            "nonceUtilisateur" => $utilisateurAvecEmail->getNonce()
        );
        $pdoStatement->execute($values);

        parent::ajouter($utilisateurAvecEmail);
    }

    protected function getNomsColonnesRead(): array
    {
        return array_merge(["emailUtilisateur", "emailAValiderUtilisateur", "nonceUtilisateur"], parent::getNomsColonnesRead());
    }

    protected function getJointuresRead(): String
    {
        return "JOIN UtilisateurAvecEmail ue ON Utilisateurs.loginUtilisateur = ue.loginUtilisateurEmail ";
    }


}