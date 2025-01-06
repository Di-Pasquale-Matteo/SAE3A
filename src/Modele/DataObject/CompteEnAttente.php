<?php

namespace App\Jicursum\Modele\DataObject;


class CompteEnAttente extends Utilisateur
{
    private String $nomCompteAttente;
    private String $prenomCompteAttente;
    private String $formation;
    private String $etablissementCompteAttente;

    public function __construct(String $loginEcole,
                                String $mdpEcole,
                                ?String $emailEcole,
                                ?String $emailAValiderEcole,
                                ?String $nonceEcole,
                                String $nomEcole,
                                String $prenomEcole,
                                String $formation,
                                String $etablissement
    )
    {
        parent::__construct($loginEcole, $mdpEcole, $emailEcole, $emailAValiderEcole, $nonceEcole);
        $this->nomCompteAttente = $nomEcole;
        $this->prenomCompteAttente = $prenomEcole;
        $this->formation = $formation;
        $this->etablissementCompteAttente = $etablissement;
    }

    public function clone(): CompteEnAttente
    {
        return new CompteEnAttente(
            $this->getLogin(),
            $this->getMdp(),
            $this->getEmail(),
            $this->getEmailAValider(),
            $this->getNonce(),
            $this->getNomCompteAttente(),
            $this->getPrenomCompteAttente(),
            $this->getFormation(),
            $this->getEtablissementCompteAttente()
        );
    }

    public function getType(): string
    {
        return "CompteEnAttente";
    }

    public function getNomCompteAttente(): string
    {
        return $this->nomCompteAttente;
    }

    public function getPrenomCompteAttente(): string
    {
        return $this->prenomCompteAttente;
    }

    public function getFormation(): string
    {
        return $this->formation;
    }

    public function getEtablissementCompteAttente(): string
    {
        return $this->etablissementCompteAttente;
    }



}