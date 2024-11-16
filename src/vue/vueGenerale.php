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
<!--CSS du Framework BootStrap-->
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h1 class="text-primary">Bootstrap fonctionne !</h1>
    <button class="btn btn-success">Clic-moi</button>
</div>

<header>
    <div id='divTitre'>
        <img id='LogoSite' alt="Logo du Site" src="../ressources/images/Logo.png">
        <h1><a href="controleurFrontal.php">JiCursum</a></h1>
    </div>
    <?php
    if ($type == 'etudiant'){
        $nomPrenomEtudiant = htmlspecialchars(ControleurEtudiant::getNomPrenomEtudiantConnecte());
        echo "<h2>$nomPrenomEtudiant</h2>\n";
    }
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

<div class="messagesFlash">
    <?php
    /** @var string[] $messagesFlash */
    foreach($messagesFlash as $type => $messageFlash) {
        $typeEcho = strtoupper($type);
        echo <<<HTML
        <div class="alert alert-$type">
            <div class="alert-content">
                <span class="alert-type">$typeEcho</span>
                <span class="alert-message">$messageFlash[0]</span>
            </div>
            <span class="alert-close-btn">×</span>
        </div>
        HTML;
    }
    ?>
</div>


</body>
</html>
<script src="../ressources/js/script.js"></script>
<!--Script JS de BootStrap-->
<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Sélectionner tous les messages flash
        const messages = document.querySelectorAll('.alert');

        // Afficher chaque notification avec un délai progressif
        messages.forEach((message, index) => {
            setTimeout(() => {
                message.classList.add('fade-in'); // Appliquer la transition pour faire apparaître la notification
            }, 250 * (index + 1)); // Décaler l'apparition de chaque notification
        });

        // Attendre 9 secondes avant de commencer à retirer les notifications
        setTimeout(() => {
            Array.from(messages).reverse().forEach((message, index) => {
                setTimeout(() => {
                    message.classList.remove('fade-in'); // Retirer la transition pour faire disparaître la notification

                    setTimeout(() => {
                        message.remove();
                    }, 300); // Attendre l'animation de disparition (300ms)
                }, 1000 * (index + 1)); // Attendre 1 seconde entre chaque suppression de notification
            });
        }, 9000);
    });


    document.querySelectorAll('.alert-close-btn').forEach(button => {
        button.addEventListener('click', () => {
            button.parentElement.classList.remove('fade-in')
            setTimeout(() => {
                button.parentElement.style.display = 'none'; // Suppression complète après l'animation
            }, 400); // Correspond au délai de l'animation
        });
    });
</script>