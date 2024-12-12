<?php

namespace App\Jicursum\Modele\DataObject;

abstract class Utilisateur extends AbstractDataObject
{

    private string $login;
    private string $mdp;
    private ?String $email;
    private ?String $emailAValider;
    private ?String $nonce;

    public function __construct(string $login, string $mdp, ?String $email, ?String $emailAValider, ?String $nonce)
    {
        $this->login = $login;
        $this->mdp = $mdp;
        $this->email = $email;
        $this->emailAValider = $emailAValider;
        $this->nonce = $nonce;
    }

    public abstract function clone(): Utilisateur;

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