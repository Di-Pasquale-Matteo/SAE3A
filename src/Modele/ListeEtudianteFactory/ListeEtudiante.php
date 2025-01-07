<?php

namespace App\Jicursum\Modele\ListeEtudianteFactory;

use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;
use App\Jicursum\Modele\Repository\AbstractRepository;
use App\Jicursum\Modele\Repository\AgregationRepository;
use App\Jicursum\Modele\Repository\UtilisateurRepository;

abstract class ListeEtudiante
{
    protected int $numeroPage;
    protected int $nbEtudiantPage;
    protected bool $estDernierePage;

    public function __construct(int $numeroPage, int $nbEtudiantPage)
    {
        $this->numeroPage = $numeroPage;
        $this->nbEtudiantPage = $nbEtudiantPage;
    }

    abstract function getWhereListe(): string;

    abstract protected function getValueSQL(): array;

    /** @return NoteAgregationsEtudiant[] */
    public function getListeEtudiante(): array
    {
        $offset = ($this->numeroPage-1)*$this->nbEtudiantPage;
        $nbEtudiantALire = $this->nbEtudiantPage+1;
        $sql = $this->getSelect()
            . $this->getWhereListe()
            . $this->getOrderBy()
            . " LIMIT $nbEtudiantALire OFFSET $offset;";AbstractRepository::debugQuery($sql,$this->getValueSQL());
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

    public function estDernierePage(): bool
    {
        return $this->estDernierePage;
    }

    protected function getSelect(): String{
        return "SELECT * FROM Etudiants e JOIN Utilisateurs u ON u.loginUtilisateur = e.loginEtudiant ";
    }

    protected function getOrderBy(): String
    {
        return "";
    }

}