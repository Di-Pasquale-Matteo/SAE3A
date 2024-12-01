<?php

namespace App\Jicursum\Modele\Repository;

abstract class UtilisateurAvecEmailRepository extends UtilisateurRepository
{

    public abstract function getTagEmail(): array;

    public function getNomTableUtilisateurEmail(string $login): string
    {
        return self::getNomTable();
    }

    public function getTagEmailUtilisateurEmail(string $login): array
    {
        return self::getTagEmail();
    }
}