<link rel="stylesheet" href="../ressources/css/styleImporterNotes.css">
<div>
    <form action="../web/controleurFrontal.php" method="POST" enctype="multipart/form-data">
        <!--enctype précise le type d'encodage des données qui seronts envoyées au serveur à partir de ce formulaire.
        multipart/form-data permet de gérer les données d'un formulaire ainsi que des fichiers,
        sans ça l'information s'envoie mal au serveur-->
        <input type='hidden' name='action' value='importerFichierNotes'>
        <input type='hidden' name='controleur' value='administrateur'>
        <label for="file"><strong>Choisissez un fichier contenant des notes depuis SCODOC :</strong></label>
        <input type="file" name="file" id="file" accept=".xlsx, .xls"><!--Un input de fichiers (type) avec valeur de post file (name) et accepte que les formats dans accept-->
        <button type="submit" name="submit">Envoyer</button>
    </form>
</div>

