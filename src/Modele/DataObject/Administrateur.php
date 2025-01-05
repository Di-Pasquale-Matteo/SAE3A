<?php

namespace App\Jicursum\Modele\DataObject;

class Administrateur extends Utilisateur{

    public function __construct(String  $login,
                                String  $mdp,
                                ?string $email,
                                ?String $emailAValider,
                                ?String $nonce)
    {
        parent::__construct($login, $mdp, $email, $emailAValider, $nonce);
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