<?php

use App\Jicursum\Configuration\ConfigurationSite;

file_put_contents(__DIR__ . '/../../temp/progress.txt', json_encode([
    'total' => 1,
    'current' => 0
]));
?>
<!--suppress HtmlUnknownTarget -->
<link rel='stylesheet' href='../ressources/css/styleImporterNotes.css'>

<h2>Choisissez un fichier contenant des notes depuis SCODOC :</h2>
<form class='importerNotes shadow' method='<?php echo (ConfigurationSite::getDebug()? 'get' : 'post') ?>' action="../web/controleurFrontal.php" enctype="multipart/form-data">
    <input type='hidden' name='action' value='importerFichierNotes'>
    <input type='hidden' name='controleur' value='administrateur'>

    <input type='file' name='file' accept='.xlsx, .xls'><!--Un input de fichiers (type) avec valeur de post file (name) et accepte que les formats dans accept-->
    <button type='submit' onclick='checkProgress()' name='submit'>Envoyer</button>
</form>

<div class='my-5 w-50' id='progress-container'>
    <span class='h3 fw-bold' id='progress-text'></span>
    <div class='shadow' id='progress-frame'>
        <div id='progress-bar'></div>
    </div>
</div>

<!--Script pour la progression du chargement des notes-->
<script>
    const repoName = '<?=basename(dirname(__DIR__,2))?>';
    const progressContainer = document.getElementById('progress-bar');
    const progressText = document.getElementById('progress-text');
    progressText.innerText = `Aucune importation en cours`;

    function checkProgress() {
        fetch('/'+repoName+'/temp/progress.txt')
            .then(response => response.json())
            .then(data => {
                progressText.innerText = `Insérées : ${data.current}/${data.total}`;
                progressContainer.style.width = (data.current / data.total * 100) + '%';
                if (data.current < data.total)
                        setTimeout(checkProgress, 200); // Vérifie toutes les 4 secondes
                else
                    document.getElementById('progress-text').innerText = 'Importation terminée !';
            })
            .catch(error => {
                console.error('Il y a eu un problème avec la requête fetch:', error);
                // document.getElementById('progress-text').innerText = 'Erreur de chargement de la progression.' ;
                setTimeout(checkProgress, 5000);
            });
    }
</script>

