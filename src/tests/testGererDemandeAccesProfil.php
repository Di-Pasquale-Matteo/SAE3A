<?php

require_once __DIR__ . '/../Lib/Psr4AutoloaderClass.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/..');

use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\Repository\EtudiantRepository;

$loginEtudiant1 = "loginNormal";
$etudiant1 = new Etudiant($loginEtudiant1,"mdp");

$loginEtudiant2 = "login','loginHackeur'); --";
$etudiant2 = new Etudiant($loginEtudiant2,"mdp'");

$loginEcole1 = "IUT";
$ecole1 = new Ecole($loginEcole1,"azerty");

$loginEcole2 = "IAE',;";
$ecole2 = new Ecole($loginEcole2,"123");

$sqlCleanSetup = "
DELETE FROM Utilisateurs WHERE login = :loginEtu1 OR login = :loginEtu2 OR login = :loginEcole1 OR login = :loginEcole2;
DELETE FROM DemandesAutorisation WHERE loginEtudiantDemande = :loginEtu1 AND loginEcoleDemande = :loginEcole1;
DELETE FROM DemandesAutorisation WHERE loginEtudiantDemande = :loginEtu1 AND loginEcoleDemande = :loginEcole2;
DELETE FROM DemandesAutorisation WHERE loginEtudiantDemande = :loginEtu2 AND loginEcoleDemande = :loginEcole1;
DELETE FROM DemandesAutorisation WHERE loginEtudiantDemande = :loginEtu2 AND loginEcoleDemande = :loginEcole2;

DELETE FROM Autorisations WHERE loginEtudiantAutorisation = :loginEtu1 AND loginEcoleAutorisation  = :loginEcole1;
DELETE FROM Autorisations WHERE loginEtudiantAutorisation = :loginEtu1 AND loginEcoleAutorisation  = :loginEcole2;
DELETE FROM Autorisations WHERE loginEtudiantAutorisation = :loginEtu2 AND loginEcoleAutorisation  = :loginEcole1;
DELETE FROM Autorisations WHERE loginEtudiantAutorisation = :loginEtu2 AND loginEcoleAutorisation  = :loginEcole2;

DELETE FROM Etudiants WHERE loginEtudiant = :loginEtu1 OR loginEtudiant = :loginEtu2;
DELETE FROM Ecoles WHERE loginEcole = :loginEcole1 OR loginEcole = :loginEcole2;

INSERT INTO Utilisateurs VALUES (:loginEtu1, 'mdp');
INSERT INTO Utilisateurs VALUES (:loginEtu2, 'mdp');
INSERT INTO Utilisateurs VALUES (:loginEcole1, 'mdp');
INSERT INTO Utilisateurs VALUES (:loginEcole2, 'mdp');

INSERT INTO Etudiants VALUES (:loginEtu1, 'mdp', '1','Dylan','Bob','mail');
INSERT INTO Etudiants VALUES (:loginEtu2, 'mdp', '1','Dylan','Bob','mail');
INSERT INTO Ecoles VALUES (:loginEcole1, 'mdp');
INSERT INTO Ecoles VALUES (:loginEcole2, 'mdp');

INSERT INTO DemandesAutorisation VALUES (:loginEtu1, :loginEcole1);
INSERT INTO DemandesAutorisation VALUES (:loginEtu1, :loginEcole2);
INSERT INTO DemandesAutorisation VALUES (:loginEtu2, :loginEcole1);
INSERT INTO DemandesAutorisation VALUES (:loginEtu2, :loginEcole2);

";
$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sqlCleanSetup);
$values = array(
"loginEtu1" => $loginEtudiant1,
"loginEtu2" => $loginEtudiant2,
"loginEcole1" => $loginEcole1,
"loginEcole2" => $loginEcole2
);
try{
$pdoStatement->execute($values);
}
catch(PDOException $e){
echo "<p>Erreur dans le setup : " . $e->getMessage() ."</p>";
}
$pdoStatement->closeCursor();

$loginEtudiant1HTML = htmlspecialchars($loginEtudiant1);
$loginEtudiant2HTML = htmlspecialchars($loginEtudiant2);
$loginEcole1HTML = htmlspecialchars($loginEcole1);
$loginEcole2HTML = htmlspecialchars($loginEcole2);

echo "<p>Test accepter demande ($loginEtudiant1HTML et $loginEcole1HTML) : " ;
try {
    if(EtudiantRepository::accepterDemandeAccesProfil($etudiant1, $ecole1))
    {
        echo "pass";
    }
    else{
        echo "fail";
    }
}
catch (PDOException $e) {
    echo "fail";
}
echo "</p>";

echo "<p>Test refuser demande ($loginEtudiant1HTML et $loginEcole2HTML) : " ;
try {
    if(EtudiantRepository::refuserDemandeAccesProfil($etudiant1, $ecole2))
    {
        echo "pass";
    }
    else{
        echo "fail";
    }
}
catch (PDOException $e) {
    echo "fail";
}
echo "</p>";

echo "<p>Test accepter demande ($loginEtudiant2HTML et $loginEcole1HTML) : " ;
try {
    if(EtudiantRepository::accepterDemandeAccesProfil($etudiant2, $ecole1))
    {
        echo "pass";
    }
    else{
        echo "fail";
    }
}
catch (PDOException $e) {
    echo "fail";
}
echo "</p>";

echo "<p>Test refuser demande ($loginEtudiant2HTML et $loginEcole2HTML) : " ;
try {
    if(EtudiantRepository::refuserDemandeAccesProfil($etudiant2, $ecole2))
    {
        echo "pass";
    }
    else{
        echo "fail";
    }
}
catch (PDOException $e) {
    echo "fail";
}
echo "</p>";

echo "<p>Test accepter inexsitante ($loginEtudiant2HTML et $loginEcole2HTML)" ;
    try {
        if(!EtudiantRepository::accepterDemandeAccesProfil($etudiant2, $ecole2))
        {
            echo "pass";
        }
        else{
            echo "fail";
        }
    }
    catch (PDOException $e) {
        echo "fail";
    }
    echo "</p>";