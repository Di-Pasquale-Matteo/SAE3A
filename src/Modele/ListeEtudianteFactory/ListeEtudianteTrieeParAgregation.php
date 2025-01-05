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

    public function __construct(int $numeroPage, int $nbEtudiantPage, String $numeroAgregation, bool $estCroissant)
    {
        parent::__construct($numeroPage, $nbEtudiantPage);
        $this->numeroAgregation = $numeroAgregation;
        $this->estCroissant = $estCroissant;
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
        $sql = "SELECT e.*, resultat FROM Etudiants e 
                JOIN Utilisateurs u ON u.loginUtilisateur = e.loginEtudiant 
                JOIN AgregationEtudiant Ae ON Ae.loginEtudiant = e.loginEtudiant "
            . $this->getWhereListe()
            . "ORDER BY resultat " .$isDecroissant
            . " LIMIT $nbEtudiantALire OFFSET $offset;";
        AbstractRepository::debugQuery($sql, $this->getValueSQL()); die;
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
        return "WHERE Ae.numeroAgregation = :numeroAgregation;";
    }


    protected function getValueSQL(): array
    {
        return ['numeroAgregation' => $this->numeroAgregation];
    }
}