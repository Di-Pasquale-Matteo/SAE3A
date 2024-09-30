<?php

namespace App\Jicursum\Modele\UtilisateurDataObject;

class Utilisateur{
    private String $login;
    private String $mdp;

    public function getLogin(): string
    {
        return $this->login;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function getMdp(): string
    {
        return $this->mdp;
    }

    public function setMdp(string $mdp): void
    {
        $this->mdp = $mdp;
    }
}