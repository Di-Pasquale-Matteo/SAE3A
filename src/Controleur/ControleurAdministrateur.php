<?php

namespace App\Jicursum\Controleur;

use App\Jicursum\Modele\Repository\AdministrateurRepository;
use Shuchkin\SimpleXLSX;

class ControleurAdministrateur extends ControleurUtilisateur
{
    public static function importerFichierNotes(): void {
        $filePath = AdministrateurRepository::importerFichierNotes();
        if($filePath == null) return;

        $donneesAInserer = AdministrateurRepository::traiterExcel($filePath);

        AdministrateurRepository::insererDansBaseDeDonnees($donneesAInserer);
    }
}