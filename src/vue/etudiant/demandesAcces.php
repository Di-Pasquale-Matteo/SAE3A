<?php
use App\Jicursum\Modele\DataObject\Ecole;
/** @var Ecole[] $ecoles */
/** @var string $loginEtudiant */
$loginEtudiantURL = rawurlencode($loginEtudiant);
$prefix = "controleurFrontal.php?controleur=etudiant&loginEtudiant=$loginEtudiantURL&loginEcole=";

echo "<style>tr{height: 4em;} </style>";
if(!empty($ecoles)) : ?>
    <h2>Demandes des Écoles à l'accès à votre profil</h2>
    <table class='text-center'>
        <tbody>
            <tr>
                <th>Login de l'École</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Formation</th>
                <th>Établissement</th>
                <th colspan='2'>Choix</th>
            </tr>
    <?php foreach ($ecoles as $ecole) :
        $login = $ecole->getLogin();
        $loginHTML = htmlspecialchars($login);
        $loginURL = rawurlencode($login);
        $nomHTML = htmlspecialchars($ecole->getNomEcole());
        $prenomHTML = htmlspecialchars($ecole->getPrenomEcole());
        $formationHTML = htmlspecialchars($ecole->getFormation());
        $etablissementHTML = htmlspecialchars($ecole->getEtablissement());
        ?>
        <tr>
            <td><?=$loginHTML?></td>
            <td><?=$nomHTML?></td>
            <td><?=$prenomHTML?></td>
            <td><?=$formationHTML?></td>
            <td><?=$etablissementHTML?></td>
            <td><a class='btn btn-success' href='<?=$prefix?><?=$loginURL?>&action=accepterDemandeAcces'>Accepter</a></td>
            <td><a class='btn btn-danger' href='<?=$prefix?><?=$loginURL?>&action=refuserDemandeAcces'>Refuser</a></td>
        </tr>
    <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <h2>Aucune demande en attente !</h2>
<?php endif; ?>
