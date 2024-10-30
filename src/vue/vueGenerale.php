<?php
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Controleur\ControleurEtudiant;
/** @var string $titre */
$type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
$nomClasseControleur = 'App\Jicursum\Controleur\\Controleur' . ucfirst($type);
?>
<!--suppress HtmlUnknownTarget -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="../ressources/css/styleGeneral.css">
    <meta charset="UTF-8">
    <title>JiCursum | <?=$titre?></title>
<!--Font Oswald de google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div id='divTitre'>
        <img id='LogoSite' alt="Logo du Site" src="../ressources/images/Logo.png">
        <h1><a href="controleurFrontal.php">JiCursum</a></h1>
    </div>
    <?php
    if ($type == 'etudiant')
        echo "<p>".ControleurEtudiant::getNomPrenomEtudiantConnecte()."</p>\n";
    ?>
    <nav>
        <ul>
<?php
/** @var ControleurUtilisateur $nomClasseControleur */
$boutons_nav = $nomClasseControleur::getBoutonsNav();
foreach ($boutons_nav as $nomBouton => $actionBouton)
    echo "            <li><a href='controleurFrontal.php?action=$actionBouton' >".$nomBouton."</a></li>\n";

?>
        </ul>
        <img id='settings' src='../ressources/images/settings.svg' alt='Logo paramètres'>
    </nav>

</header>
<main>
    <?php
    /** @var string $cheminCorpsVue */
    require __DIR__ . "/{$cheminCorpsVue}";
    ?>
</main>

<footer>
    <div>
        <p>UNIVERSITÉ DE MONTPELLIER</p>
        <p>163 rue Auguste Broussonnet</p>
        <p>34090 Montpellier</p>
    </div>
    <img id="Logo_UM_IUT" src="../ressources/images/UM+IUT.png" alt="Logo de l'Université de Montpellier et de l'I.U.T Montpellier Sète">
</footer>

<div>
    <?php
    /** @var string[][] $messagesFlash */
    foreach($messagesFlash as $type => $messagesFlashPourUnType) {
        // $type est l'une des valeurs suivantes : "success", "info", "warning", "danger"
        // $messagesFlashPourUnType est la liste des messages flash d'un type
        foreach ($messagesFlashPourUnType as $messageFlash) {
            echo <<< HTML
            <div class="alert alert-$type">
               $messageFlash
            </div>
            HTML;
        }
    }
    ?>
</div>

<?php
/** @var String $message */
if(!empty($message)){
    echo "<div id='notification-box'>\n
    <span class='close-btn' onclick='closeNotification()'>×</span>
    <p>$message</p>
</div>";
}
?>

</body>
</html>
<script src="../ressources/js/script.js"></script>