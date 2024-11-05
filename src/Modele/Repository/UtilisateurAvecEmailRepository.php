<?php

namespace App\Jicursum\Modele\Repository;

abstract class UtilisateurAvecEmailRepository extends UtilisateurRepository{

    public abstract function getTagEmail(): array;

    public function getNomTableUtilisateurEmail(String $login): string
    {
        return self::getNomTable();
    }

    public function getTagEmailUtilisateurEmail(String $login): array
    {
        return self::getTagEmail();
    }
}