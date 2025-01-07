# Nom de la BD : 

SAE3A_Q1D

# Trigger:

before_delete_ressources

before_insert_ressources

before_update_ressources

Ces trois triggers permettent de maintenir la contrainte d’intégrité référentielle de Ressources.numeroRessource vers RegroupementsNotes.numeroRegroupement.

before_delete_aggregation

before_insert_aggregation

before_update_aggregation

Ces trois triggers permettent de maintenir la contrainte d’intégrité référentielle de Aggregations.numeroAggregation vers RegroupementsNotes.numeroRegroupement.
Cette clé étrangère n’en est pas réellement une car elle est déjà la cible de la clé étrangère AggregationRessource.numeroAggregation et il semblerait que nous ne puissions pas référencer une clé étrangère dans une autre clé étrangère.

Les triggers suivant permettent de tenir à jour la table AgregationEtudiant qui contient les notes des étudiants pour chaque agrégation :

- after_insert_aggregation
- after_delete_aggregation
- AfterInsertMoyennes
- AfterInsertEtudiants
- AfterDeleteEtudiants
- AfterInsertAggregationRegroupement
- AfterDeleteAggregationRegroupement

Les triggers suivant permettent de supprimer l'utilisateur lorsque l'on supprime une de ses spécifications :

- AfterDeleteAdministrateurs
- AfterDeleteEcoles
- AfterDeleteEtudiants_Utilisateur
- AfterDeleteProfesseurs
- 

# Fonctions:

recupererTypeUtilisateur : 
Elle prend un login et renvoie le type de l’utilisateur ou une erreur si cela ne correspond a aucun.


# Procédures :

accepterDemandeCreationCompte :
Prends un login et accepte la demande de création de compte correspondante et renvoie une erreur s’il n’y en a pas. (implémenté pour les demandes de type école, mais pas professeur).

ajouterRegroupementAgregation :
Prends un numéro de RegroupementsNotes et un d’Agrégations et ajoute le regroupement dans l'agrégation avec le coefficient donné. S'il y était déjà, modifie juste le coefficient.

creerAgregation :
Prends un numéro et crée l’agrégation.

creer étudiant :
Prends un login, mdp, numeroEtudiant, nom, prenom, parcours et un mail et crée l'objet étudiant s'il n'existe pas. S'il existe, maintien à jour son parcours.

demanderAccesProfil :
Prends un login d’école et un d’étudiant pour les ajouter à la table DemandesAutorisation

getAgregationsAccessible :
Prends un login et renvoie les agrégations auxquelles cet utilisateur a accès.

insererDemandeCreationCompteEcole :
Prends un login Ecole et crée un nouveau CompteEnAttente en faisant les vérifications nécessaires.

insererMoyenne :
Elle prend un login et appelle la fonction recupererEtudiant pour mettre à jour ou lui ajouter la note dans la ressource qui est passé en paramètre.

modifierAvisPoursuiteEtudes :
Modifie ou crée un avis de poursuite d'étude pour un étudiant. Passe cet avis en définitif.

recupererAgregation :
Renvoie les informations de l’agrégation dont le numéro est passé en paramètre.

recupererLoginEtudiantAccessible :
Renvoie les logins des étudiants dont l’école (dont le login est passé en paramètre) a l’autorisation de voir le profil.

recupererMoyennes :
Prends un login étudiant et renvoie ses notes.

recupererRegroupementsAgregation :
Prends un numéro d'agrégation et remplie une table virtuelle avec les regroupements contenus dans cette agrégation.

supprimerAgregation :
Prends un numéro agrégation et la supprime.

supprimerRegroupementAgregation :
Prends un numéro d'agrégation et un numéro de regroupement et supprime le second du premier.

updateAgregationEtudiant :
Prends un numéro d'agrégation et un numéro de regroupement ainsi qu'un coefficient et change le coefficient de ce regroupement pour cette agrégation.
Maintien aussi à jour la valeur coefficient et la note de chaque étudiant dans Agrégation étudiante
