<?php
namespace App\Jicursum\Controleur;

class ControleurUtilisateur
{

    public static function afficherAccueil(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Accueil",
            "cheminCorpsVue" => "accueil.php",
            "message" => $message,
        ]);
    }

    public static function afficherImporterNotes(String $message = "") : void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Importer des Notes",
            "cheminCorpsVue" => "importerNotes.php",
            "message" => $message
        ]);
    }

    public static function importerFichierNotes(): void {
        $message = "";
        if (!isset($_POST['submit']))
             $message = "Aucun fichier n'a été sélectionné.";
        else {
            //$_FILES est une variable globale pour gérer les fichiers uploadés via un HTML form
            //Tous ces attributs sons ici dessous :
            //name, tmp_name ("chemin temporaire ou le fichier est stocké sur le serv"),
            //size (en octets), error (0 si pas d'erreur), type (ex: image/jpg)
            $file = $_FILES['file'];

            // Extraire l'extension du fichier
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            // Définir les extensions autorisées
            $allowed = array('xlsx', 'xls');

            // Vérifier si l'extension est autorisée
            if (!in_array($fileExt, $allowed))
                $message =  "Vous ne pouvez importer que des fichiers XLXS ou XLS.";

            // Vérifier qu'il n'y a pas d'erreurs
            else if ($file['error'] !== 0)
                $message =  "Erreur lors de l'importation du fichier.";
            // Limiter à 5MB
            else if ($file['size'] > 5 * 1024 * 1024) //1 Ko = 1024 octets et 1 Mo = 1024 Ko
                $message =  "Le fichier est trop volumineux.";
            else {
                // Créer un nom unique pour le fichier et définir le chemin d'upload
                $fileNewName = uniqid('', true) . "." . $fileExt;
                $fileDestination = $_SERVER['DOCUMENT_ROOT'] . '/uploads/' . $fileNewName;
                //La variable globale $_SERVER contient des infos sur le serveur web,
                // l'environnement d'exécution, et la requête HTTP courante.

                // Déplacer le fichier vers le dossier de destination
                if (!is_dir($_SERVER['DOCUMENT_ROOT'] . '/uploads/')) {
                    mkdir($_SERVER['DOCUMENT_ROOT'] . '/uploads', 0755, true);
                }

                move_uploaded_file($file['tmp_name'], $fileDestination);

                $message =  "Fichier importé avec succès!";

                /*if(!self::traiterExcel($fileDestination))
                    $message = "Impossible de traiter le fichier Excel.";*/
            }
        }




        self::afficherImporterNotes($message);
    }

    public static function traiterExcel(string $filePath): bool {
        //A faire
        /*$spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();

        foreach ($worksheet->getRowIterator() as $row) {
            $data = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            foreach ($cellIterator as $cell) {
                $data[] = $cell->getValue();  // Récupérer les valeurs de chaque cellule
            }

            self::insererDansBaseDeDonnees($data); // Insertion dans la base de données
        }
        */
        return true;
    }

    public static function insererDansBaseDeDonnees(array $data): void {
        //A faire
        /*// Exemple de requête, à adapter en fonction de ta structure de base de données
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO notes (etudiant, note, matiere) VALUES (?, ?, ?)");
        $stmt->execute([$data[0], $data[1], $data[2]]);  // Correspond aux colonnes du fichier*/
    }







    public static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    public static function afficherErreur(string $messageErreur = ""): void
    {
        self::afficherVue("vueGenerale.php", [
            "messageErreur" => $messageErreur,
            "titre" => "Erreur",
            "cheminCorpsVue" => "erreur.php"
        ]);
    }

    public static function afficherListe(String $message = "") : void {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Liste des Étudiants",
            "cheminCorpsVue" => "liste.php",
            "message" => $message,
        ]);
    }
}