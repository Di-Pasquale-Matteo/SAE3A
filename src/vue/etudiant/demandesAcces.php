<?php
use App\Jicursum\Modele\DataObject\Ecole;
/** @var Ecole[] $ecoles */
/** @var string $loginEtudiant */
$loginEtudiantURL = rawurlencode($loginEtudiant);
$prefix = "controleurFrontal.php?controleur=etudiant&loginEtudiant=$loginEtudiantURL&loginEcole=";

echo "<style>tr{height: 4em;} table{width: 30vw} </style>";
if(!empty($ecoles)) {
    echo "<h2>Demandes des Écoles à l'accès à votre profil</h2>
    <table class='text-center'>
        <tbody>
            <tr>
                <th>Login de l'École</th>
                <th colspan='2'>Choix</th>
            </tr>\n";
    foreach ($ecoles as $ecole) {
        $login = $ecole->getLogin();
        $loginHTML = htmlspecialchars($login);
        $loginURL = rawurlencode($login);
        echo "        <tr>
            <td>$loginHTML</td>
            <td><a class='btn btn-success' href='$prefix$loginURL&action=accepterDemandeAcces'>Accepter</a></td>
            <td><a class='btn btn-danger' href='$prefix$loginURL&action=refuserDemandeAcces'>Refuser</a></td>
        </tr>\n";
    }
    echo "        </tbody>
    </table>\n";
} else
    echo '<h2>Aucune demande en attente !</h2>';
