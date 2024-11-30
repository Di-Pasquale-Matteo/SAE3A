<?php

namespace App\Jicursum\Modele\Repository;

use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;

abstract class UtilisateurRepository extends AbstractRepository
{

    public static function recupererTypeUtilisateurParLogin(String $login): ?String
    {
        $sql = "SELECT recupererTypeUtilisateur(:login) AS nomTable";
        $resultat = self::fetchSingle($sql, ['login' => $login]);

        if (!$resultat) {
            $type = ConnexionUtilisateur::getTypeUtilisateurConnecte();
            MessageFlash::ajouter('warning', "Pas d'utilisateur trouvé avec ce login");
            ControleurUtilisateur::redirectionVersActionURL("afficherVueParDefaut", $type);
        }

        return $resultat["nomTable"];
    }

    public static function recupererAvisPossibles(): array
    {
        $resultat = self::fetchAll("SELECT labelAvis FROM Avis");
        return array_column($resultat, 'labelAvis');
    }

    private static function getWhereEtudiantRecherche(): string
    {
        return "WHERE loginEtudiant LIKE :rechercheTag
                OR mailEtudiant LIKE :rechercheTag
                OR numEtudiant LIKE :rechercheTag
                OR CONCAT(nomEtudiant, ' ', prenomEtudiant) LIKE :rechercheTag
                OR CONCAT(prenomEtudiant, ' ', nomEtudiant) LIKE :rechercheTag";
    }

    public static function countEtudiantRecherche(string $recherche)
    {
        $sql = "SELECT COUNT(*) FROM Etudiants " . self::getWhereEtudiantRecherche();
        $values = array("rechercheTag" => "%$recherche%");
        $resultat = self::fetchSingle($sql,$values);
        return $resultat["COUNT(*)"];
    }


    /** @return NoteAgregationsEtudiant[] */
    public static function recupererListeEtudiants(string $recherche, int $numeroPage, int $nbEtudiantPage): array
    {
        $offset = ($numeroPage - 1) * $nbEtudiantPage;
        $sql = "SELECT * FROM Etudiants " . self::getWhereEtudiantRecherche() . " LIMIT $nbEtudiantPage OFFSET $offset";
        $etudiants = self::fetchAll($sql,["rechercheTag" => "%$recherche%"]);

        $offset = ($numeroPage - 1) * $nbEtudiantPage;
        $sql = "SELECT * FROM Etudiants " . self::getWhereEtudiantRecherche() . " LIMIT :limit OFFSET :offset";
        $values = [
            'rechercheTag' => "%$recherche%",
            'limit' => $nbEtudiantPage,
            'offset' => $offset,
        ];

        $etudiants = self::fetchAll($sql, $values);

        $agregations = ControleurUtilisateur::getAgregationsAccessible();
        $tableauResultat = [];
        foreach ($etudiants as $etudiant) {
            $tableauResultat[] = self::construireNoteAgregation($etudiant,$agregations);
        }
        return $tableauResultat;
    }

    private static function construireNoteAgregation(array $etudiantFormatTableau, array $agregations): NoteAgregationsEtudiant
    {
        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->construireDepuisTableauSQL($etudiantFormatTableau);
        $noteAgregEtudiant = new NoteAgregationsEtudiant($etudiant);
        $login = $etudiant->getLogin();

        foreach ($agregations as $agregation) {
            $sql = "SELECT resultat, coefficientTotal, nbRegroupementManquant FROM SAE3A_Q1D.AgregationEtudiant 
                WHERE loginEtudiant = :loginTag AND numeroAgregation = :numAgregationTag";
            $agregEtudiantFormatTableau = self::fetchSingle($sql, [
                'loginTag' => $login,
                'numAgregationTag' => $agregation->getNumero(),
            ]);

            $agregEtudiant = AgregationEtudiantRepository::construireAgregationEtudiant($agregation, $agregEtudiantFormatTableau);
            $noteAgregEtudiant->ajouterAgregationEtudiant($agregEtudiant);
        }

        return $noteAgregEtudiant;
    }

    public static function creerAgregation(string $numeroRegroupement, ?string $nom, string $loginAuteur): void
    {
        AgregationRepository::creerAgregation($numeroRegroupement, $nom, $loginAuteur);
    }

    public static function supprimerAgregation(string $numeroAgregation): void
    {
        AgregationRepository::supprimerAgregation($numeroAgregation);
    }

    public static function ajouterRegroupementAgregation(string $numeroAgregation, string $numeroRegroupement, int $coefficient): void
    {
        AgregationRepository::ajouterRegroupementAgregation($numeroAgregation, $numeroRegroupement, $coefficient);
    }

    public static function supprimerRegroupementAgregation(string $numeroAgregation, string $numeroRegroupement): void
    {
        AgregationRepository::supprimerRegroupementAgregation($numeroAgregation, $numeroRegroupement);
    }

    public static function recupererAgregation(string $numeroAgregation): Agregation
    {
        return AgregationRepository::recupererAgregation($numeroAgregation);
    }

    public static function recuperRegroupementsAgregation(string $numeroAgregation): array
    {
        return AgregationRepository::recuperRegroupementsAgregation($numeroAgregation);
    }

    public static function recupererRegroupementPossibleAjouter(string $numeroAgregation): array
    {
        return AgregationRepository::recupererRegroupementPossibleAjouter($numeroAgregation);
    }

    static function debugQuery($sql, $values)
    {
        echo "<p>$sql</p>\n";
        foreach ($values as $key => $value) {
            // Ajouter des guillemets pour les valeurs de type string
            $value = is_string($value) ? "'$value'" : $value;
            // Remplacer les tags par les valeurs
            $sql = str_replace(":$key", $value, $sql);
        }
        echo "<p>$sql</p>\n";
    }
}
