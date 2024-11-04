<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurAdministrateur;
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Aggregation;
use PDOException;
use Shuchkin\SimpleXLSX;

class AdministrateurRepository
{


    /**
     * @return ?String $filePath du fichier importé depuis le formulaire et NULL si erreur
     */
    public static function importerFichierNotes(): ?string
    {
        if (!isset($_POST['submit'])) {
            $message = "Aucun fichier n'a été sélectionné.";
        } else {
            //$_FILES est une variable globale pour gérer les fichiers uploadés via un HTML form
            $file = $_FILES['file'];
            // Extraire l'extension du fichier
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            // Définir les extensions autorisées
            $allowed = array('xlsx', 'xls');
            // Vérifier si l'extension est autorisée
            if (!in_array($fileExt, $allowed))
                $message = "Vous ne pouvez importer que des fichiers XLXS ou XLS.";
            else if ($file['error'] !== 0)
                $message = "Erreur lors de l'importation du fichier.";
            else if ($file['size'] > 5 * 1024 * 1024) // Limiter à 5 MO
                $message = "Le fichier est trop volumineux.";
            else {
                // Créer un nom unique pour le fichier et définir le chemin d'upload
                $fileNewName = uniqid('', true) . "." . $fileExt;
                $fileDestination = $_SERVER['DOCUMENT_ROOT'] . '/uploads/' . $fileNewName;

                // Déplacer le fichier vers le dossier de destination
                if (!is_dir($_SERVER['DOCUMENT_ROOT'] . '/uploads/')) {
                    mkdir($_SERVER['DOCUMENT_ROOT'] . '/uploads', 0755, true);
                }

                move_uploaded_file($file['tmp_name'], $fileDestination);
                return $fileDestination;
            }
        }

        ControleurAdministrateur::afficherImporterNotes($message);
        return null;
    }

    public static function traiterExcel(string $filePath): ?array
    {
        if ($spreadsheet = SimpleXLSX::parse($filePath)) {
            $rows = $spreadsheet->rows();

            $nomsColonnes = array_unique($rows[0]); //Équivaut à l'entête du fichier
            $semestre = self::trouverSemestreAvecEnteteFichier($nomsColonnes);
            print_r($nomsColonnes);

            // Détecte les colonnes Ressources à fusionner
            $clesAMerge = []; // Stockera les colonnes à fusionner
            if ($semestre >= 4) {
                foreach ($nomsColonnes as $colonne)
                    // On cherche les colonnes de type R4.A.x, R4.B.x, R4.D.x
                    if (preg_match('/^R' . $semestre . '\.([ABD])\.(\d{2})$/', $colonne, $matches)) {
                        $ressourceNum = $matches[2];  // Le numéro de la ressource, ex: 01, 02, ...
                        $clesAMerge["R$semestre.$ressourceNum"][] = $colonne;  // On associe les variantes A, B, D à une clé unique
                    }
//                print_r($clesAMerge);
            }

            $donneesAInserer = [];
            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip ligne header

                // Mapper les valeurs à leurs noms de colonnes correspondants
                $values = [];
                foreach ($nomsColonnes as $numColonne => $nomColonne)
                    $values[$nomColonne] = trim($row[$numColonne]); //trim() pour supprimer les espaces (ou d'autres caractères) en début et en fin d'un string.
                // Vérifie la 1e colonne pour voir si on est à la fin
                if ($values['etudid'] === 'etud_codes' || empty($values['etudid'])) break;
                // Ces lignes correspondantes sont vides donc on ne les lit pas
                if ($values['Parcours'] === 'Dém.') continue;

                // Fusion des colonnes R4.A.x, R4.B.x, R4.D.x en une seule clé R4.x
                if ($semestre >= 4)
                    foreach ($clesAMerge as $cleGenerale => $colonnesMemesRessources)
                        foreach ($colonnesMemesRessources as $cleRessource) //Trouver la colonne non nulle (correspondant au parcours de l'élève"
                            if (!empty($values[$cleRessource])) {
                                $values[$cleGenerale] = $values[$cleRessource];  // Assigner la valeur à la clé générale
                                unset($values[$cleRessource]); // Supprimer les anciennes colonnes (A, B, D)
                            }

                //Swap les clés et valeurs pour qu'elles soient organisés dans un ordre plus lisible
                $orderedKeys = array_unique([
                    "code_nip", "Nom", "Prénom", // "Moy", "etudid",
                    "R$semestre.01", "R$semestre.02", "R$semestre.03", "R$semestre.04", "R$semestre.05", "R$semestre.06",
                    "R$semestre.07", "R$semestre.08", "R$semestre.09", "R$semestre.10", "R$semestre.11", "R$semestre.12",
//                    "UE $semestre.1", "UE $semestre.2", "UE $semestre.3", "UE $semestre.4", "UE $semestre.5", "UE $semestre.6",
                ]);
                $valuesOrdered = array_intersect_key($values, array_flip($orderedKeys));

                // Enlève le chiffre avant le point dans les clés
                $valuesOrdered = array_combine(
                    array_map(fn($col) => preg_replace('/^\d+\./', 'UE ', $col), array_keys($valuesOrdered)),
                    $valuesOrdered
                );

                //Ajoute $valueOrdered de la boucle actuelle à $donneesAInserer
                $donneesAInserer[] = $valuesOrdered;
            }
            return $donneesAInserer;
        } else {
            echo SimpleXLSX::parseError();
            return null;
        }
    }

    /**
     * @param array $entete Toujours appelé avec la premiere ligne du document dans traiterExcel
     * @return int|null
     * Cherche un Pattern UE x.1 dans $entete, où X est le numéro du semestre et X ∈ [1;5]
     */
    private static function trouverSemestreAvecEnteteFichier(array $entete): ?int
    {
        for ($i = 1; $i < 5; $i++)
            if (in_array("UE $i.1", $entete))
                return $i;
        return null;
    }

    public static function insererDansBaseDeDonnees(array $donneesAInserer): void
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $pdo->beginTransaction();

        $sql = "SELECT insererMoyenne(:numEtudiant, :nomEtudiant, :prenomEtudiant , :numRessource ,:noteRessource)";
        $pdoStatement = $pdo->prepare($sql);
        try {
            echo "<p>$sql</p>\n";
            foreach ($donneesAInserer as $ligneNotes) {
                $donneesRessourcesEtudiant = self::extraireRessources($ligneNotes);
                foreach ($donneesRessourcesEtudiant as $values) {
//                    print_r($values);
//                    (new ControleurUtilisateur)->debugQuery($sql, $values);
                    $pdoStatement->execute($values);
                }
            }
            $pdo->commit();
            echo "Insertion réussie.\n\n";
        } catch (PDOException $e) {
            $pdo->rollBack();
            echo "Erreur lors de l'exécution de la requête : " . $e->getMessage();
        }
    }

    private static function extraireRessources($ligneNotes): array
    {
        $resultat = [];
        foreach ($ligneNotes as $cle => $valeur) {
            if (preg_match('/^R\d+\.\d+$/', $cle)) { // Si la clé est de la forme "R4.xx"
                $numeroRessource = $cle; // Numéro de la ressource (ex : R4.01)
                $noteRessource = $valeur; // Note de la ressource

                $resultat[] = [
                    'numEtudiant' => $ligneNotes['code_nip'],
                    'nomEtudiant' => $ligneNotes['Nom'],
                    'prenomEtudiant' => $ligneNotes['Prénom'],
                    'numRessource' => $numeroRessource,
                    'noteRessource' => $noteRessource,
                ];
            }
        }
        return $resultat;
    }

    public static function creerAggregation(String $numeroRessource, ?String $nom, String $loginAuteur):void
    {
     AggregationRepository::creerAggregation($numeroRessource, $nom, $loginAuteur);
    }

    public static function supprimerAggregation(String $numeroAggregation):void
    {
        AggregationRepository::supprimerAggregation($numeroAggregation);
    }

    public static function ajouterRessourceAggregation(String $numeroAggregation, String $numeroRessource, int $coefficient):void
    {
        AggregationRepository::ajouterRessourceAggregation($numeroAggregation, $numeroRessource, $coefficient);
    }

    public static function supprimerRessourceAggregation(String $numeroAggregation, String $numeroRessource):void
    {
        AggregationRepository::supprimerRessourceAggregation($numeroAggregation, $numeroRessource);
    }

    public static function getAggregationsAccessible(String $loginUtilisateur): array
    {
        return AggregationRepository::getAggregationsAccessible($loginUtilisateur);
    }

    public static function recupererAggregation(String $numeroAggregation): Aggregation{
        return AggregationRepository::recupererAggregation($numeroAggregation);
    }
}