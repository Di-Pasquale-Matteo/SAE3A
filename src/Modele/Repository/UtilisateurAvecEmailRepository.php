<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Utilisateur;
use App\Jicursum\Modele\DataObject\UtilisateurAvecEmail;

abstract class UtilisateurAvecEmailRepository extends UtilisateurRepository{

    /** @var UtilisateurAvecEmail $objet */
    public function ajouter(Utilisateur $objet): void
    {
        $sql = "INSERT INTO SAE3A_Q1D.UtilisateurAvecEmail (loginUtilisateurEmail, emailUtilisateur, emailAValiderUtilisateur, nonceUtilisateur)
                VALUES (:loginUtilisateurEmail, :emailUtilisateur, :emailAValiderUtilisateur, :nonceUtilisateur)";
        $values = array(
            "loginUtilisateurEmail" => $objet->getLogin(),
            "emailUtilisateurEmail" => $objet->getEmail(),
            "emailAValiderUtilisateur" => $objet->getEmailAValider(),
            "nonceUtilisateur" => $objet->getNonce()
        );
        self::execute($sql, $values);

        parent::ajouter($objet);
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