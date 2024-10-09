<?php
/** @var \App\Jicursum\Modele\UtilisateurDataObject\DataObject\CompteAttente $compteAttente */
if ($compteAttente->getType()=="Ecole"){
    echo "<p>La demande de l'école de login ".$compteAttente->getLogin()." a bien été acceptée !</p>";
}
else{
    echo "<p>La demande du professeur de login ".$compteAttente->getLogin()." a bien été acceptée !</p>";
}
require_once(__DIR__ . "/demandesCreation.php");
?>
