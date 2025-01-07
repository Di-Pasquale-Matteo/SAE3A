<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;

use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

class ListeEtudianteTrieeParAgregation extends ListeEtudiante
{
    private String $numeroAgregation;
    private bool $estCroissant;
    private String $loginEcole;

    public function __construct(int $numeroPage, int $nbEtudiantPage, String $numeroAgregation, bool $estCroissant, String $loginEcole = "")
    {
        parent::__construct($numeroPage, $nbEtudiantPage);
        $this->numeroAgregation = $numeroAgregation;
        $this->estCroissant = $estCroissant;
        $this->loginEcole = $loginEcole;
    }


    /** @return NoteAgregationsEtudiant[] */
    public function getListeEtudiante(): array
    {
        $offset = ($this->numeroPage-1)*$this->nbEtudiantPage;
        $nbEtudiantALire = $this->nbEtudiantPage+1;
        $isDecroissant = "";
        if(!$this->estCroissant){
            $isDecroissant = "DESC";
        }
        $sql = "SELECT e.*,u.* FROM Etudiants e 
                JOIN Utilisateurs u ON u.loginUtilisateur = e.loginEtudiant 
                JOIN AgregationEtudiant Ae ON Ae.loginEtudiant = e.loginEtudiant "
            . $this->getWhereListe()
            . " ORDER BY resultat " .$isDecroissant
            . " LIMIT $nbEtudiantALire OFFSET $offset";
        $etudiantsFormatTableau = AbstractRepository::fetchAll($sql,$this->getValueSQL());

        $agregations = AgregationRepository::getAgregationsAccessible();
        $etudiants = [];

        $nbEtudiantLu = 0;
        foreach ($etudiantsFormatTableau as $etudiantFormatTableau) {
            if ($nbEtudiantLu < $this->nbEtudiantPage) {
                $etudiants[] =  UtilisateurRepository::construireNoteAgregation($etudiantFormatTableau,$agregations);
            }
            $nbEtudiantLu ++;
        }
        $this->estDernierePage = $nbEtudiantLu <= $this->nbEtudiantPage;
        return $etudiants;
    }

    function getWhereListe(): string
    {
        $where = "WHERE Ae.numeroAgregation = :numeroAgregation ";
        if ($this->loginEcole != "") {
            $where .= "AND EXISTS (SELECT * FROM Autorisations WHERE loginEtudiantAutorisation = e.loginEtudiant AND loginEcoleAutorisation = :loginEcole)";
        }
        return $where;
    }


    protected function getValueSQL(): array
    {
        $value = ['numeroAgregation' => $this->numeroAgregation];
        if ($this->loginEcole != ""){
            $value['loginEcole'] = $this->loginEcole;
        }
        return $value;
    }
}