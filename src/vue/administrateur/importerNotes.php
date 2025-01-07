<?php
use App\Jicursum\Configuration\ConfigurationSite;

\App\Jicursum\Controleur\ControleurAdministrateur::initialiserProgression();
?>
<!--suppress HtmlUnknownTarget -->
<h2>Choisissez un fichier contenant des notes depuis SCODOC :</h2>
<form class='importerNotes shadow'
      method='POST'
      action="../web/controleurFrontal.php"
      enctype="multipart/form-data"
      onsubmit="checkProgress();">
    <input type='hidden' name='action' value='importerFichierNotes'>
    <input type='hidden' name='controleur' value='administrateur'>
    <input type='file' name='file' accept='.xlsx, .xls'>
    <button type='submit' name='submit'>Envoyer</button>
</form>

<div class='my-5 w-50' id='progress-container'>
    <span class='h3 fw-bold' id='progress-text'></span>
    <div class='shadow' id='progress-frame'>
        <div id='progress-bar'></div>
    </div>
</div>

<!--Script pour la progression du chargement des notes-->
<script>
    const repoName = '<?=basename(dirname(__DIR__,3))?>';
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

