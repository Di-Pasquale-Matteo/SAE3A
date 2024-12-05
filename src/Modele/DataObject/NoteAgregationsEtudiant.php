<?php

namespace App\Jicursum\Modele\DataObject;

class NoteAgregationsEtudiant{

    private Etudiant $etudiant;

    /** @var AgregationEtudiant[] $tabAgregationEtudiant  */
    private array $tabAgregationEtudiant = array();

    public function __construct(Etudiant $etudiant)
    {
        $this->etudiant = $etudiant;
    }

    public function getEtudiant(): Etudiant {
        return $this->etudiant->clone();
    }

    public function ajouterAgregationEtudiant(AgregationEtudiant $agregationEtudiant): void
    {
        $this->tabAgregationEtudiant[] = $agregationEtudiant;
    }

    public function getTabAgregationEtudiant(): array {
        return $this->tabAgregationEtudiant;
    }
}
