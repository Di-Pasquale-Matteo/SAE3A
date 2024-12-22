<?php

namespace App\Jicursum\Modele\DataObject;

class Administrateur extends Utilisateur{

    public function __construct(String $login,
                                String $mdp,
                                ?string $emailEtudiant,
                                ?String $emailAValiderEtudiant,
                                ?String $nonceEtudiant)
    {
        parent::__construct($login, $mdp, $emailEtudiant, $emailAValiderEtudiant, $nonceEtudiant);
    }

    public function clone(): Administrateur
    {
        return new Administrateur(
            $this->getLogin(),
            $this->getMdp(),
            $this->getEmail(),
            $this->getEmailAValider(),
            $this->getNonce()
        );
    }

    public function getType(): string
    {
        return "administrateur";
    }
}