<?php

namespace App\Jicursum\Modele\DataObject;

abstract class UtilisateurAvecEmail extends Utilisateur{

    private ?String $email;
    private ?String $emailAValider;
    private ?String $nonce;

    public function __construct(String $login, String $mdp, ?String $email, ?String $emailAValider, ?String $nonce){
        parent::__construct($login, $mdp);
        $this->email = $email;
        $this->emailAValider = $emailAValider;
        $this->nonce = $nonce;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getEmailAValider(): ?string
    {
        return $this->emailAValider;
    }

    public function setEmailAValider(?string $emailAValider): void
    {
        $this->emailAValider = $emailAValider;
    }

    public function getNonce(): ?string
    {
        return $this->nonce;
    }

    public function setNonce(?string $nonce): void
    {
        $this->nonce = $nonce;
    }

    public function aValideEmail(): bool{
        return $this->getEmail() != "";
    }

    public abstract function getType(): string;

}