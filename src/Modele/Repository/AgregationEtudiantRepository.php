<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\AgregationEtudiant;
use App\Jicursum\Modele\DataObject\Etudiant;

class AgregationEtudiantRepository{

    public static function construireAgregationEtudiant(Agregation $agregation, array $agregationEtudiantFormatTableau): AgregationEtudiant
    {
        $note = $agregationEtudiantFormatTableau["resultat"];
        $nbRegroupementManquant = $agregationEtudiantFormatTableau["nbRegroupementManquant"];
        $estVide = $agregationEtudiantFormatTableau['coefficientTotal'] == 0;

        return new AgregationEtudiant($agregation, $note, $estVide, $nbRegroupementManquant);


    }

}