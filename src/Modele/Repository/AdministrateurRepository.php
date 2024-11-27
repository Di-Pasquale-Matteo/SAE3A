<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurAdministrateur;
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Lib\MotDePasse;
use App\Jicursum\Modele\DataObject\Administrateur;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Utilisateur;
use PDOException;
use Shuchkin\SimpleXLSX;

class AdministrateurRepository extends UtilisateurRepository
{


    /**
     * @return ?String $filePath du fichier importé depuis le formulaire et NULL si erreur
     */
    public static function importerFichierNotes(): ?string
    {
        //$_FILES est une variable globale pour gérer les fichiers uploads via un HTML form
        if (!isset($_FILES['file'])) {
            MessageFlash::ajouter('warning', "Aucun fichier n'a été transmis.");
            ControleurAdministrateur::redirectionVersActionURL("afficherImporterNotes", "administrateur");
            return null;
        }
        $file = $_FILES['file'];
        // Extraire l'extension du fichier
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        // Définir les extensions autorisées
        $allowed = array('xlsx', 'xls');
        // Vérifier si l'extension est autorisée
        if (!in_array($fileExt, $allowed)){
            MessageFlash::ajouter('warning', "Extension de fichier non pris en charge");
            ControleurAdministrateur::redirectionVersActionURL("afficherImporterNotes", "administrateur");
            return null;
        }
        if ($file['error'] !== 0) {
            MessageFlash::ajouter('warning', "Erreur lors de l'importation du fichier.");
            ControleurAdministrateur::redirectionVersActionURL("afficherImporterNotes", "administrateur");
            return null;
        }
        if ($file['size'] > 5 * 1024 * 1024){ // Limiter à 5 MO
            MessageFlash::ajouter('warning', "Le fichier est trop volumineux.");
            ControleurAdministrateur::redirectionVersActionURL("afficherImporterNotes","administrateur");
            return null;
        }
        return $file['tmp_name'];
    }

    public static function traiterExcel(string $filePath): ?array
    {
        $spreadsheet = SimpleXLSX::parse($filePath) ;
        if (!$spreadsheet) {
            MessageFlash::ajouter("warning", "Impossible de traiter le fichier.");
            ControleurAdministrateur::redirectionVersActionURL("afficherImporterNotes","administrateur");
            return null;
        }
        $rows = $spreadsheet->rows();

        $nomsColonnes = array_unique($rows[0]); //Équivaut à l'entête du fichier
        $semestre = self::trouverSemestreAvecEnteteFichier($nomsColonnes);

        // Détecte les colonnes Ressources à fusionner
        $clesAMerge = [];
        if($semestre >= 4)
            $clesAMerge = self::detecteLesColonnesRessourcesAFusionner($semestre, $nomsColonnes);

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

            // Fusion des colonnes R4.A.x, R4.B.x, R4.D.x en une seule clé R4.x la ou le parcours n'est pas une information utile
            if ($semestre >= 4)
                $values = self::mergeLesCles($clesAMerge, $values);

            //Garde et ordonne uniquement les clés qui nous intéressent.
            $valuesOrdered = self::filterEtOrdonnerLesCles($values, $semestre);

            //Ajoute $valueOrdered de la boucle actuelle à $donneesAInserer
            $donneesAInserer[] = $valuesOrdered;
        }
        return $donneesAInserer;
    }

    /**
     * @param array $entete Toujours appelé avec la premiere ligne du document dans traiterExcel
     * @return int|null
     * Cherche UE x.1 dans $entete, où X est le numéro du semestre et X ∈ [1;5]
     */
    private static function trouverSemestreAvecEnteteFichier(array $entete): ?int
    {
        for ($i = 1; $i <= 5; $i++)
            if (in_array("UE $i.1", $entete))
                return $i;
        return null;
    }

    /**
     * @param int $semestre
     * @param array $nomsColonnes
     * @return array
     *
     */
    public static function detecteLesColonnesRessourcesAFusionner(int $semestre, array $nomsColonnes): array
    {
        $clesAMerge = []; // Stockera les colonnes à fusionner
        foreach ($nomsColonnes as $colonne)
            // On cherche les colonnes de type R4.A.x, R4.B.x, R4.D.x
            if (preg_match('/^R' . $semestre . '\.([ABD])\.(\d{2})$/', $colonne, $matches)) {
                $ressourceNum = $matches[2];  // Le numéro de la ressource, ex : 01, 02, ...
                if( ($semestre == 4 and $ressourceNum <= 7) or ($semestre == 5 and $ressourceNum <= 3))
                    $clesAMerge["R$semestre.$ressourceNum"][] = $colonne;  // On associe les variantes A, B, D à une clé unique
            }
        return $clesAMerge;
    }

    /**
     * @param array $clesAMerge
     * @param array $values
     * @return array
     */
    public static function mergeLesCles(array $clesAMerge, array $values): array
    {
        foreach ($clesAMerge as $cleMere => $cleEnfant)
            foreach ($cleEnfant as $cle){
                if (!empty($values[$cle])) //Trouver la colonne non nulle (correspondant au parcours de l'élève)
                    $values[$cleMere] = $values[$cle];
                unset($values[$cle]);
            }
        return $values;
    }

    /**
     * @param array $values
     * @param int|null $semestre
     * @return array
     */
    public static function filterEtOrdonnerLesCles(array $values, ?int $semestre): array
    {
        //Enlever le .01 des colonnes Portfolio
        $ancienneClePortfolio = "P$semestre.01";
        if (array_key_exists($ancienneClePortfolio, $values)) {
            $nouvelleClePortfolio = "P$semestre";
            $values[$nouvelleClePortfolio] = $values[$ancienneClePortfolio];
            unset($values[$ancienneClePortfolio]);
        }

        if($semestre == 5){
            $values["S5.D"] = $values["S5.D.01"];
            unset($values["S5.D.01"]);
        }

        $parcours = $values['Parcours'];
        //Swap les clés et valeurs pour qu'elles soient organisés dans un ordre plus lisible
        $orderedKeys = array_unique([
            "code_nip", "Nom", "Prénom", // "Moy", "etudid",
            "R$semestre.01", "R$semestre.02", "R$semestre.03", "R$semestre.04", "R$semestre.05", "R$semestre.06",
            "R$semestre.07", "R$semestre.08", "R$semestre.09", "R$semestre.10", "R$semestre.11", "R$semestre.12",

            "R$semestre.$parcours.04", "R$semestre.$parcours.05", "R$semestre.$parcours.06", "R$semestre.$parcours.07",
            "R$semestre.$parcours.08", "R$semestre.$parcours.09", "R$semestre.$parcours.10", "R$semestre.$parcours.11",
            "R$semestre.$parcours.12", "R$semestre.$parcours.13", "R$semestre.$parcours.14",

            "S$semestre.01", "S$semestre.02", "S$semestre.03", "S$semestre.04", "S$semestre.05", "S$semestre.06",
            "S$semestre.$parcours", "S4.St",

            "P$semestre",

            'Parcours'
        ]);
        //Garder uniquement les clés en commun entre $values et $orderedKeys
        $valuesFiltered = array_intersect_key($values, array_flip($orderedKeys));

        //Ranger les clés dans le même ordre que l'array $orderedKeys
        $valuesOrdered = [];
        foreach ($orderedKeys as $key) {
            if (isset($valuesFiltered[$key])) {
                $valuesOrdered[$key] = $valuesFiltered[$key];
            }
        }
        return $valuesOrdered;
    }

    /**
     * @param array $donneesAInserer
     */
    public static function insererDansBaseDeDonnees(array $donneesAInserer): void
    {
        $totalEtudiants = count($donneesAInserer);
        $etudiantsInseres = 0;
        $nbNotesInserees = 0;

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $pdo->beginTransaction();

        $sqlEtudiant = "CALL creerEtudiant(:loginEtudiant, :mdpEtudiant, :numEtudiant, :nomEtudiant, :prenomEtudiant,:parcoursEtudiant )";
        $pdoStatementEtudiant = $pdo->prepare($sqlEtudiant);

        $sql = "CALL insererMoyenne(:numEtudiant, :numRessource ,:noteRessource)";
        $pdoStatement = $pdo->prepare($sql);
        try {
            foreach ($donneesAInserer as $ligneNotes) {
                $pdoStatementEtudiant->execute(self::extraireEtudiant($ligneNotes));

                //Insérer la note dans la BD
                $donneesRessourcesEtudiant = self::extraireRessources($ligneNotes);
                foreach ($donneesRessourcesEtudiant as $values) {
                    if ($pdoStatement->execute($values))
                        $nbNotesInserees++;
                }

                $etudiantsInseres++;
                //Mettre à jour le fichier progression
                file_put_contents(__DIR__ . '/../../../temp/progress.txt', json_encode([
                    'total' => $totalEtudiants,
                    'current' => $etudiantsInseres
                ]));
            }
            $pdo->commit();
            MessageFlash::ajouter("success","Insertion réussie | $nbNotesInserees notes insérées.");
            ControleurAdministrateur::redirectionVersActionURL("afficherImporterNotes","administrateur");
        } catch (PDOException $e) {
            $pdo->rollBack();
            MessageFlash::ajouter("warning", "Les données n'ont pas pu être insérer correctement");
            ControleurAdministrateur::redirectionVersActionURL("afficherImporterNotes","administrateur");
        }
    }

    private static function extraireEtudiant($ligneNotes): array{
            $resultat = [
                'loginEtudiant' => self::creeLoginEtudiant($ligneNotes['code_nip']),
                'mdpEtudiant' => MotDePasse::hacher($ligneNotes['code_nip']),
                'numEtudiant' => $ligneNotes['code_nip'],
                'nomEtudiant' => $ligneNotes['Nom'],
                'prenomEtudiant' => $ligneNotes['Prénom'],
                'parcoursEtudiant' => $ligneNotes["Parcours"]
                ];
        return $resultat;
    }

    private static function extraireRessources($ligneNotes): array
    {
        $patternsAcceptes = [
            '/^R\d+\.\d+$/',                // Correspond à R1.01, R3.12, etc.
            '/^R\d+\.([ABD])\.(\d{2})$/',   // Correspond à R4.A.01, R5.D.10, etc.
            '/^S\d\.\d{2}$/',               // Correspond à S1.01, S2.04, etc.
            '/^S\d\.[ABD]$/',               // Correspond à S3.A, S3.B, S3.D
            '/^S\d\.St$/',                  // Correspond à S4.St
            '/^P\d$/',                      // Correspond à P4
        ];

        $resultat = [];
        foreach ($ligneNotes as $cle => $valeur)
            foreach ($patternsAcceptes as $pattern)
                if (preg_match($pattern, $cle)) { // Si la clé est de la forme "R4.xx"
                    $numeroRessource = $cle; // Numéro de la ressource (ex : R4.01)
                    if($valeur == '~' or empty($valeur))
                        continue;
                    $noteRessource = $valeur; // Note de la ressource sur 20

                    $resultat[] = [
                        'numEtudiant' => self::creeLoginEtudiant($ligneNotes['code_nip']),
                        'numRessource' => $numeroRessource,
                        'noteRessource' => $noteRessource,
                    ];
                }
        return $resultat;
    }

    /**
     * return une chaine de caractere pouvant servir de login a l'étudiant.
     * pas de verification encore implementé
     */
    private static function creeLoginEtudiant(String $codeNip): String{
        return $codeNip;
    }

    public function getNomTable(): string
    {
        return 'Administrateurs';
    }

    public function getNomClePrimaire(): string
    {
        return 'loginAdmin';
    }

    protected function getNomsColonnes(): array
    {
        return ['loginAdmin','mdpAdmin'];
    }

    protected function formatTableauSQL(Utilisateur $objet): array
    {
        /** @var Administrateur $objet */
        return array(
            "loginTag"=>$objet->getLogin(),
            "mdpTag"=>$objet->getMdp(),
        );
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): Utilisateur
    {
        return new Administrateur($objetFormatTableau['loginAdmin'],$objetFormatTableau['mdpAdmin']);
    }

    public static function modifierAvisPoursuiteEtudes(string $poursuiteEtudes, string $loginEtudiant, string $avis, int $estDefinitif): void
    {
        $sql = "CALL modifierAvisPoursuiteEtudes(:poursuite , :login , :avis , $estDefinitif)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            'poursuite' => $poursuiteEtudes,
            'login' => $loginEtudiant,
            'avis' => $avis,
        );
        try{
            $pdoStatement->execute($values);
        } catch (PDOException $e) {
            MessageFlash::ajouter("warning", $e->getMessage()."Problème lors la modification de l'avis");
            ControleurUtilisateur::redirectionVersActionURL("afficherNotes&loginEtudiant=$loginEtudiant","utilisateur");
        }

    }

    public static function creerAgregation(String $numeroRegroupement, ?String $nom, String $loginAuteur):void
    {
     AgregationRepository::creerAgregation($numeroRegroupement, $nom, $loginAuteur);
    }

    public static function supprimerAgregation(String $numeroAgregation):void
    {
        AgregationRepository::supprimerAgregation($numeroAgregation);
    }

    public static function ajouterRegroupementAgregation(String $numeroAgregation, String $numeroRegroupement, int $coefficient):void
    {
        AgregationRepository::ajouterRegroupementAgregation($numeroAgregation, $numeroRegroupement, $coefficient);
    }

    public static function supprimerRegroupementAgregation(String $numeroAgregation, String $numeroRegroupement):void
    {
        AgregationRepository::supprimerRegroupementAgregation($numeroAgregation, $numeroRegroupement);
    }

    public static function getAgregationsAccessible(String $loginUtilisateur): array
    {
        return AgregationRepository::getAgregationsAccessible($loginUtilisateur);
    }

    public static function recupererAgregation(String $numeroAgregation): Agregation{
        return AgregationRepository::recupererAgregation($numeroAgregation);
    }

    public static function recuperRegroupementsAgregation(String $numeroAgregation): array{
        return AgregationRepository::recuperRegroupementsAgregation($numeroAgregation);
    }

    public static function recupererRegroupementPossibleAjouter(String $numeroAgregation): array{
        return AgregationRepository::recupererRegroupementPossibleAjouter($numeroAgregation);
    }

    public static function stockerParametreAvis(String $nomPoursuite, String $labelAvis, float $valeurMin): void{
        $sql = "INSERT INTO ParametresAvis VALUES (:nomPoursuiteTag, :labelAvisTag, :valeurMinTag)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'nomPoursuiteTag' => $nomPoursuite,
            'labelAvisTag' => $labelAvis,
            'valeurMinTag' => $valeurMin,
        );
        $pdoStatement->execute($values);
    }

    public static function stockerPlusieursParametresAvis(String $nomPoursuite,String $numeroAgregation, array $AvisValeur): void {
        $sqlDelete = "DELETE FROM ParametresAvis WHERE nomPoursuiteEtudeParametre = :nomPoursuiteTag";
        $pdoStatementDelete = ConnexionBaseDeDonnees::getPdo()->prepare($sqlDelete);
        $valuesDelete = array(
            'nomPoursuiteTag' => $nomPoursuite,
        );
        $pdoStatementDelete->execute($valuesDelete);
        foreach ($AvisValeur as $labelAvis => $valeurMin){
            self::stockerParametreAvis($nomPoursuite, $labelAvis, $valeurMin);
        }
        $sqlUpdate = "UPDATE PoursuitesEtudes SET numeroAgregation = :numeroAgregationTag WHERE nomPoursuiteEtude = :nomPoursuiteTag";
        $pdoStatementUpdate = ConnexionBaseDeDonnees::getPdo()->prepare($sqlUpdate);
        $valuesUpdate = array(
            'numeroAgregationTag' => $numeroAgregation,
            'nomPoursuiteTag' => $nomPoursuite,
        );
        $pdoStatementUpdate->execute($valuesUpdate);
    }

    public static function estAvis(String $avis): bool {
        $sql = "SELECT * FROM Avis WHERE labelAvis = :labelAvisTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('labelAvisTag' => $avis);
        $pdoStatement->execute($values);
        return $pdoStatement->rowCount() > 0;
    }

    public static function estPoursuite(String $poursuite): bool {
        $sql = "SELECT * FROM PoursuitesEtudes WHERE nomPoursuiteEtude = :nomPoursuiteEtudeTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('nomPoursuiteEtudeTag' => $poursuite);
        $pdoStatement->execute($values);
        return $pdoStatement->rowCount() > 0;
    }

    public static function estAgregation(String $agregation): bool {
        $sql = "SELECT * FROM Aggregations WHERE numeroAggregation = :numeroAgregationTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('numeroAgregationTag' => $agregation);
        $pdoStatement->execute($values);
        return $pdoStatement->rowCount() > 0;
    }

    public static function recupererNomsPoursuitesEtude(): array {
        $sql = "SELECT nomPoursuiteEtude FROM PoursuitesEtudes";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        return $pdoStatement->fetchAll();
    }

    public static function recupererPoursuiteEtudeParNom(String $nomPoursuiteEtude): array {
        $sql = "SELECT numeroAgregation FROM PoursuitesEtudes WHERE nomPoursuiteEtude = :nomPoursuiteEtudeTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('nomPoursuiteEtudeTag' => $nomPoursuiteEtude);
        $pdoStatement->execute($values);
        return $pdoStatement->fetchAll();
    }

    public static function recupererAgregations(): array {
        $sql = "SELECT numeroAggregation FROM Aggregations";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        return $pdoStatement->fetchAll();
    }

    private static function coefficientSuperieur0(string $loginEtudiant, string $numeroAgregation): bool{
        $sql = "SELECT coefficientTotal FROM AgregationEtudiant WHERE numeroAgregation = :numeroAgregationTag AND loginEtudiant = :loginEtudiantTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('numeroAgregationTag' => $numeroAgregation,
            'loginEtudiantTag' => $loginEtudiant,);
        $pdoStatement->execute($values);
        $coef = $pdoStatement->fetch();
        return $coef[0] > 0;
    }

    private static function recupererResultatAgregation(string $loginEtudiant, string $numeroAgregation): float{
        $sql = "SELECT resultat FROM AgregationEtudiant WHERE numeroAgregation = :numeroAgregationTag AND loginEtudiant = :loginEtudiantTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('numeroAgregationTag' => $numeroAgregation,
            'loginEtudiantTag' => $loginEtudiant,);
        $pdoStatement->execute($values);
        $resultat = $pdoStatement->fetch();
        return $resultat[0];
    }

    private static function appliquerParametresAvisPourUnEtudiant(string $poursuiteEtudes, string $numeroAgregation, Etudiant $etudiant){
        $loginEtudiant = $etudiant->getLogin();
        if (!self::coefficientSuperieur0($loginEtudiant, $numeroAgregation)){
            self::modifierAvisPoursuiteEtudes($poursuiteEtudes, $loginEtudiant, 'Aucun Avis', 0);
            return;
        }
        $resultat = self::recupererResultatAgregation($loginEtudiant, $numeroAgregation);
        $sql = "SELECT labelAvisParametre,valeurMinimum FROM ParametresAvis 
        WHERE nomPoursuiteEtudeParametre = :nomPoursuiteEtudeParametreTag AND valeurMinimum <= :valeurMinimumTag ORDER BY valeurMinimum DESC";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array('nomPoursuiteEtudeParametreTag' => $poursuiteEtudes,
            'valeurMinimumTag' => $resultat);
        $pdoStatement->execute($values);
        $avisValeur = $pdoStatement->fetch();
        self::modifierAvisPoursuiteEtudes($poursuiteEtudes, $loginEtudiant, $avisValeur['labelAvisParametre'],0);
    }

    public static function appliquerParametresAvis(string $poursuiteEtudes, string $numeroAgregation): void {
        $etudiants = (new EtudiantRepository())->recuperer();
        foreach ($etudiants as $etudiant){
            self::appliquerParametresAvisPourUnEtudiant($poursuiteEtudes, $numeroAgregation, $etudiant);
        }
    }

}