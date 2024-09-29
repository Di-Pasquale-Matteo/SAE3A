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

$login1 = 'IAE';
$mdp1 = 'password';
$login2 = "IUT', 'mdpHacké') --";
$mdp2 = "mdpNormal') --";
$login3 = 'GEA & a=b';
$mdp3 = 'password &c=d';
$login4 = '<h1>Polytech</h1> ';
$mdp4 = '<h3>password</h3>';

$sql = "
DELETE FROM Utilisateurs WHERE login=:login1 OR login=:login2 OR login=:login3 OR login=:login4;

INSERT INTO Utilisateurs(login, mdp) VALUES(:login1,:mdp1);
INSERT INTO Utilisateurs(login, mdp) VALUES(:login2, :mdp2);
INSERT INTO Utilisateurs(login, mdp) VALUES(:login3,:mdp3);
INSERT INTO Utilisateurs(login, mdp) VALUES(:login4,:mdp4);

DELETE FROM CompteEnAttente WHERE loginCompteAttente=:login1 OR loginCompteAttente=:login2 OR loginCompteAttente=:login3 OR loginCompteAttente=:login4;

INSERT INTO CompteEnAttente(loginCompteAttente, mdpCompteAttente, type) VALUES(:login1,:mdp1, 'Ecole');
INSERT INTO CompteEnAttente(loginCompteAttente, mdpCompteAttente, type) VALUES(:login2, :mdp2, 'Ecole');
INSERT INTO CompteEnAttente(loginCompteAttente, mdpCompteAttente, type) VALUES(:login3,:mdp3, 'Ecole');
INSERT INTO CompteEnAttente(loginCompteAttente, mdpCompteAttente, type) VALUES(:login4,:mdp4, 'Ecole');
";
$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
$values = array(
    'login1' => $login1, 'mdp1' => $mdp1,
    'login2' => $login2, 'mdp2' => $mdp2,
    'login3' => $login3, 'mdp3' => $mdp3,
    'login4' => $login4, 'mdp4' => $mdp4
);
$pdoStatement->execute($values);
$pdoStatement->closeCursor();

// tests

// accepterDemande
$ecole = new Ecole($login1,$mdp1);
EcoleRepository::supprimerDemande($ecole);

$ecole = new Ecole($login2,$mdp2);
EcoleRepository::supprimerDemande($ecole);

$ecole = new Ecole($login3,$mdp3);
EcoleRepository::supprimerDemande($ecole);

$ecole = new Ecole($login4,$mdp4);
EcoleRepository::supprimerDemande($ecole);