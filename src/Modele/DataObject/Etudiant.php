<?php
namespace App\Jicursum\Modele\DataObject;

class Etudiant extends UtilisateurAvecEmail
{
    private String $numEtudiant;
    private String $nomEtudiant;
    private String $prenomEtudiant;
    private ?String $parcoursEtudiant;

    public function __construct(string $loginEtudiant,
                                string $mdpEtudiant,
                                string $numEtudiant,
                                string $nomEtudiant,
                                string $prenomEtudiant,
                                ?String $parcoursEtudiant,
                                ?string $emailEtudiant,
                                ?String $emailAValiderEtudiant,
                                ?String $nonceEtudiant)
    {
        parent::__construct($loginEtudiant, $mdpEtudiant,$emailEtudiant, $emailAValiderEtudiant, $nonceEtudiant);
        $this->numEtudiant = $numEtudiant;
        $this->nomEtudiant = $nomEtudiant;
        $this->prenomEtudiant = $prenomEtudiant;
        $this->parcoursEtudiant = $parcoursEtudiant;
    }

    public function clone(){
        $clone = new Etudiant(
            $this->getLogin(),
            $this->getMdp(),
            $this->numEtudiant,
            $this->nomEtudiant,
            $this->prenomEtudiant,
            $this->getEmail(),
            $this->getEmailAValider(),
            $this->getNonce(),
            $this->parcoursEtudiant
        );
        return $clone;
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

    public function getType():String
    {
        return 'etudiant';
    }

    public function getParcoursEtudiant(): string{
        return $this->parcoursEtudiant ?? '';
    }

}