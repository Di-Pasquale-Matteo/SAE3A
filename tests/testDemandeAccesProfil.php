<?php

use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\Repository\EcoleRepository;

$loginEtudiant1 = "loginNormal";
$etudiant1 = new Etudiant($loginEtudiant1,"mdp");

$loginEtudiant2 = "login','loginHackeur'); --";
$etudiant2 = new Etudiant($loginEtudiant2,"mdp'");

$loginEcole1 = "IUT";
$ecole1 = new Ecole($loginEcole1,"azerty");

$loginEcole2 = "IAE',;";
$ecole2 = new Ecole($loginEcole2,"123");

$sqlCleanSetup = "
DELETE FROM DemandesAutorisations WHERE loginEtudiantDemande = :loginEtu1 AND loginEcoleDemande = :loginEcole1;
DELETE FROM DemandesAutorisations WHERE loginEtudiantDemande = :loginEtu1 AND loginEcoleDemande = :loginEcole2;
DELETE FROM DemandesAutorisations WHERE loginEtudiantDemande = :loginEtu2 AND loginEcoleDemande = :loginEcole1;
DELETE FROM DemandesAutorisations WHERE loginEtudiantDemande = :loginEtu2 AND loginEcoleDemande = :loginEcole2;

DELETE FROM etudiant WHERE loginEtudiant = :loginEtu1 OR loginEtudiant = :loginEtu2;
DELETE FROM ecoles WHERE loginEcole = :loginEcole1 OR loginEcole = :loginEcole2;

INSERT INTO etudiants VALUES (:loginEtu1, mdp, 1,Dylan,Bob,mail);
INSERT INTO etudiants VALUES (:loginEtu2, mdp, 1,Dylan,Bob,mail);
INSERT INTO ecoles VALUES (:loginEcole1, mdp);
INSERT INTO ecoles VALUES (:loginEcole2, mdp);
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
    echo "Erreur dans le setup : " . $e->getMessage();
}

$loginEtudiant1HTML = htmlspecialchars($loginEtudiant1);
$loginEtudiant2HTML = htmlspecialchars($loginEtudiant2);
$loginEcole1HTML = htmlspecialchars($loginEcole1);
$loginEcole2HTML = htmlspecialchars($loginEcole2);

echo "Test demande ($loginEtudiant1HTML et $loginEcole1HTML) : " ;
if(EcoleRepository::demanderAccesProfil($etudiant1, $ecole1)){
    echo "pass";
}
else{
    echo "fail";
}

echo "Test demande ($loginEtudiant1HTML et $loginEcole2HTML) : " ;
if(EcoleRepository::demanderAccesProfil($etudiant1, $ecole2)){
    echo "pass";
}
else{
    echo "fail";
}

echo "Test demande ($loginEtudiant2HTML et $loginEcole1HTML) : " ;
if(EcoleRepository::demanderAccesProfil($etudiant2, $ecole2)){
    echo "pass";
}
else{
    echo "fail";
}
echo "Test demande ($loginEtudiant2HTML et $loginEcole2HTML) : " ;
if(EcoleRepository::demanderAccesProfil($etudiant1, $ecole1)){
    echo "pass";
}
else{
    echo "fail";
}


echo "Test d'insertion de doublon :" ;
if(!EcoleRepository::demanderAccesProfil($etudiant1, $ecole1)){
    echo "pass";
}
else{
    echo "fail";
}