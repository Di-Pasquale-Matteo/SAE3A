<?php

namespace App\Jicursum\Modele\DataObject;

class Professeur extends Utilisateur
{

    private String $nomProfesseur;
    private String $prenomProfesseur;

    public function __construct(string $loginProfesseur,
                                string $mdpProfesseur,
                                string $nomProfesseur,
                                String $prenomProfesseur,
                                ?string $emailProfesseur,
                                ?String $emailAValiderProfesseur,
                                ?String $nonceProfesseur)
    {
        parent::__construct($loginProfesseur, $mdpProfesseur,$emailProfesseur, $emailAValiderProfesseur, $nonceProfesseur);
        $this->nomProfesseur = $nomProfesseur;
        $this->prenomProfesseur = $prenomProfesseur;
    }

    public function getType(): string
    {
        return "professeur";
    }

    public function clone(): Utilisateur
    {
        return new Professeur(
            $this->getLogin(),
            $this->getMdp(),
            $this->getNomProfesseur(),
            $this->getPrenomProfesseur(),
            $this->getEmail(),
            $this->getEmailAValider(),
            $this->getNonce()
        );
    }

    public function getNomProfesseur(): string
    {
        return $this->nomProfesseur;
    }

    public function getPrenomProfesseur(): string
    {
        return $this->prenomProfesseur;
    }
}