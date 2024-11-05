<?php
/** @var Etudiant $etudiant*/

use App\Jicursum\Modele\DataObject\Etudiant;

$nomCompletHTML = htmlspecialchars($etudiant->getNomComplet());

echo "<p>La demande d'accès à l'étudiant $nomCompletHTML a bien été envoyé !</p>";
require_once(__DIR__ . "/liste.php");
?>