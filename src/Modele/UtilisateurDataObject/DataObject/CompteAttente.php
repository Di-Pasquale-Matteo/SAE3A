<?php

namespace App\Jicursum\Modele\UtilisateurDataObject\DataObject;

use App\Jicursum\Modele\UtilisateurDataObject\Utilisateur;

class CompteAttente extends Utilisateur {
    private String $login;
    private String $mdp;
    private String $type;

    public function __construct(String $login, String $mdp, String $type)
    {
        $this->login = $login;
        $this->mdp = $mdp;
        $this->type = $type;
    }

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

    public function getType(): string
    {
        return $this->type;
    }



}
