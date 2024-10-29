<?php

namespace App\Jicursum\Modele\Repository;

abstract class UtilisateurAvecEmailRepository extends UtilisateurRepository{

    public abstract function getTagEmail(): array;
}