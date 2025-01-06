<?php

namespace App\Jicursum\Modele\DataObject;

class Ecole extends Utilisateur {

    private String $nomEcole;
    private String $prenomEcole;
    private String $formation;
    private String $etablissement;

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
        $this->nomEcole = $nomEcole;
        $this->prenomEcole = $prenomEcole;
        $this->formation = $formation;
        $this->etablissement = $etablissement;
    }

    public function clone(): Ecole
    {
        return new Ecole(
            $this->getLogin(),
            $this->getMdp(),
            $this->getEmail(),
            $this->getEmailAValider(),
            $this->getNonce(),
            $this->getNomEcole(),
            $this->getPrenomEcole(),
            $this->getFormation(),
            $this->getEtablissement()
        );
    }

    public function getType(): string
    {
        return 'ecole';
    }

    public function getNomEcole(): string
    {
        return $this->nomEcole;
    }

    public function getPrenomEcole(): string
    {
        return $this->prenomEcole;
    }

    public function getFormation(): string
    {
        return $this->formation;
    }

    public function getEtablissement(): string
    {
        return $this->etablissement;
    }


}