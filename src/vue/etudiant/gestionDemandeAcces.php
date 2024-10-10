<?php
/** @var Ecole $ecole */
/** @var string $loginEtudiant */

use App\Jicursum\Modele\DataObject\Ecole;

$loginHTML = htmlspecialchars($ecole->getLogin());
?>
<link rel="stylesheet" href="../ressources/css/styleGestionDemandeAcces.css">
<table>
    <thead>
    <tr>
        <th>
            Demande de la part de l'école de login <?= $loginHTML ?>
        </th>
        <th>
            <form action="controleurFrontal.php" method="GET">
                <input type="hidden" name="controleur" value="etudiant">
                <input type="hidden" name="action" value="accepterDemandeAcces">
                <input type="hidden" name="loginEtudiant" value=<?=$loginEtudiant?>>
                <input type="hidden" name="loginEcole" value="<?php echo $ecole->getLogin(); ?>"> <!--Le formulaire encode lui même le login-->
                <button type="submit">Accepter</button>
            </form>
        </th>
        <th>
            <form action="controleurFrontal.php" method="GET">
                <input type="hidden" name="controleur" value="etudiant">
                <input type="hidden" name="action" value="refuserDemandeAcces">
                <input type="hidden" name="loginEtudiant" value=<?=$loginEtudiant?>>
                <input type="hidden" name="loginEcole" value="<?php echo $ecole->getLogin(); ?>"> <!--Le formulaire encode lui même le login-->
                <button type="submit">Refuser</button>
            </form>
        </th>
    </tr>
    </tr>
    </thead>
</table>



