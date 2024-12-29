<?php

namespace App\Jicursum\Modele\DataObject;

class Ecole extends Utilisateur {
    public function __construct(String $loginEcole, String $mdpEcole, ?String $emailEcole, ?String $emailAValiderEcole, ?String $nonceEcole)
    {
        parent::__construct($loginEcole, $mdpEcole, $emailEcole, $emailAValiderEcole, $nonceEcole);
    }

    public function clone(): Ecole
    {
        return new Ecole(
            $this->getLogin(),
            $this->getMdp(),
            $this->getEmail(),
            $this->getEmailAValider(),
            $this->getNonce()
        );
    }

    public function getType(): string
    {
        return 'ecole';
    }
}