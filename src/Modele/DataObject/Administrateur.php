<?php

namespace App\Jicursum\Modele\DataObject;

class Administrateur extends Utilisateur{
    private String $login;
    private String $mdp;

    public function __construct(String $login, String $mdp)
    {
        parent::__construct($login, $mdp);
    }
}