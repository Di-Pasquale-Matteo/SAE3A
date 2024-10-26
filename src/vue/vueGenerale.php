<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="../ressources/css/styleGeneral.css">
    <meta charset="UTF-8">
    <title><?php /** @var string $titre */

        use App\Jicursum\Lib\ConnexionUtilisateur;
        use App\Jicursum\Controleur\ControleurEtudiant;

        echo $titre; ?></title>
</head>
<body>
<header>
    <div id='divTitre'>
        <img id='LogoSite' alt="Logo du Site" src="../ressources/images/Logo.png">
        <h1><a href="controleurFrontal.php">JiCursum</a></h1>
    </div>
    <nav>
        <ul>
            <?php
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            $nomClasseControleur = 'App\Jicursum\Controleur\\Controleur' . ucfirst($type);
            $boutons_nav = $nomClasseControleur::getBoutonsNav();
            foreach ($boutons_nav as $nomBouton => $actionBouton){
                echo "<li><a href='controleurFrontal.php?action=$actionBouton' >".$nomBouton."</a></li>";
            }

            ?>
        </ul>
        <img id='settings' src='../ressources/images/settings.svg' alt='Logo paramètres'>
        <?php
        if ($type == 'Etudiant'){
            echo "<p>".ControleurEtudiant::getNomPrenomEtudiantConnecte()."</p>";
        }
        ?>
    </nav>

</header>
<main>
    <?php
    /** @var string $cheminCorpsVue */
    require __DIR__ . "/{$cheminCorpsVue}";
    ?>
</main>

<?php
/** @var String $message */
if(!empty($message)){
    echo "<div id='notification-box'>\n
    <span class='close-btn' onclick='closeNotification()'>×</span>
    <p>$message</p>
</div>";
}
?>


<footer>
    <img id="Logo_UM_IUT" src="../ressources/images/UM+IUT.png" alt="Logo de l'Université de Montpellier et de l'I.U.T Montpellier Sète">
</footer>

<script src="../ressources/js/script.js"></script>

</body>
</html>