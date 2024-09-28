<?php

require_once __DIR__ . '/../Lib/Psr4AutoloaderClass.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/..');


use App\Jicursum\Modele\DataObject\Ecole;
use App\Jicursum\Modele\Repository\ConnexionBaseDeDonnees;
use App\Jicursum\Modele\Repository\EcoleRepository;

$sql = "
DELETE FROM Utilisateurs WHERE login='IAE'OR login=:login OR login='GEA & a=b' OR login='<h1>Polytech</h1> ';

INSERT INTO Utilisateurs(login, mdp) VALUES('IAE','password');
INSERT INTO Utilisateurs(login, mdp) VALUES(:login, :mdp);
INSERT INTO Utilisateurs(login, mdp) VALUES('GEA & a=b','password &c=d');
INSERT INTO Utilisateurs(login, mdp) VALUES('<h1>Polytech</h1> ','<h3>password</h3>');
";
$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
$values = array('login' => "IUT', 'mdpHacké') --", 'mdp' => "mdpNormal') --");
$pdoStatement->execute($values);
$pdoStatement->closeCursor();

// tests
$ecole = new Ecole('IAE','password');
EcoleRepository::AccepterDemande($ecole);

$ecole = new Ecole("IUT', 'mdpHacké') --","mdpNormal') --");
EcoleRepository::AccepterDemande($ecole);

$ecole = new Ecole('GEA & a=b','password &c=d');
EcoleRepository::AccepterDemande($ecole);

$ecole = new Ecole('<h1>Polytech</h1> ','<h3>password</h3>');
EcoleRepository::AccepterDemande($ecole);