<?php
namespace App\Jicursum\Modele\DataObject;

class Etudiant extends Utilisateur
{
    private String $numEtudiant;
    private String $nomEtudiant;
    private String $prenomEtudiant;
    private ?String $mailEtudiant;
    private ?String $emailAValiderEtudiant;
    private ?String $nonceEtudiant;

    public function __construct(string $loginEtudiant,
                                string $mdpEtudiant,
                                string $numEtudiant,
                                string $nomEtudiant,
                                string $prenomEtudiant,
                                ?string $mailEtudiant,
                                ?String $emailAValiderEtudiant,
                                ?String $nonceEtudiant)
    {
        parent::__construct($loginEtudiant, $mdpEtudiant);
        $this->numEtudiant = $numEtudiant;
        $this->nomEtudiant = $nomEtudiant;
        $this->prenomEtudiant = $prenomEtudiant;
        $this->mailEtudiant = $mailEtudiant;
        $this->emailAValiderEtudiant = $emailAValiderEtudiant;
        $this->nonceEtudiant = $nonceEtudiant;
    }

    public function getNumEtudiant(): string
    {
        return $this->numEtudiant;
    }

    public function setNumEtudiant(string $numEtudiant): void
    {
        $this->numEtudiant = $numEtudiant;
    }

    public function getNomEtudiant(): string
    {
        return $this->nomEtudiant;
    }

    public function setNomEtudiant(string $nomEtudiant): void
    {
        $this->nomEtudiant = $nomEtudiant;
    }

    public function getPrenomEtudiant(): string
    {
        return $this->prenomEtudiant;
    }

    public function setPrenomEtudiant(string $prenomEtudiant): void
    {
        $this->prenomEtudiant = $prenomEtudiant;
    }

    public function getMailEtudiant(): string
    {
        return $this->mailEtudiant??"Pas de mail";
    }

    public function setMailEtudiant(string $mailEtudiant): void
    {
        $this->mailEtudiant = $mailEtudiant;
    }

    public function getEmailAValiderEtudiant(): string
    {
        return $this->emailAValiderEtudiant;
    }

    public function setEmailAValiderEtudiant(string $emailAValiderEtudiant): void
    {
        $this->emailAValiderEtudiant = $emailAValiderEtudiant;
    }

    public function getNonceEtudiant(): string
    {
        return $this->nonceEtudiant;
    }

    public function setNonceEtudiant(string $nonceEtudiant): void
    {
        $this->nonceEtudiant = $nonceEtudiant;
    }

    public function aValideEmailEtudiant(): bool{
        return $this->getMailEtudiant()!= "";
    }

}