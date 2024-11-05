<?php

namespace App\Jicursum\Modele\DataObject;

class Ecole extends UtilisateurAvecEmail {
    public function __construct(String $loginEcole, String $mdpEcole, ?String $emailEcole, ?String $emailAValiderEcole, ?String $nonceEcole)
    {
        parent::__construct($loginEcole, $mdpEcole, $emailEcole, $emailAValiderEcole, $nonceEcole);
    }

    public function getType(): string
    {
        return 'ecole';
    }
}