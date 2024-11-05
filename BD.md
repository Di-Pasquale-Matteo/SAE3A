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


# Fonctions:

recupererEtudiant :
Elle prend un login et renvoie l’étudiant avec ce login ou le crée.

recupererTypeUtilisateur : 
Elle prend un login et renvoie le type de l’utilisateur ou une erreur si cela ne correspond a aucun.

recupererUtilisateur :
Elle prend un login et renvoie l’utilisateur ou une erreur si cela ne correspond a aucun.


# Procédures :

accepterDemandeCreationCompte :
Prend un login et accepte la demande de création de compte correspondante et renvoie une erreur s’il n’y en a pas. (implémenté pour les demandes de type école, mais pas professeur).

ajouterRegroupementAggregation :
Prend un numéro de RegroupementsNotes et un d’Aggregations et ajoute le regroupement dans l'agrégation avec le coefficient donné. S'il y était déjà, modifie juste le coefficient.

creerAggregation :
Prend un numéro et crée l’agrégation.

demanderAccesProfil :
Prend un login d’école et un d’étudiant pour les ajouter à la table DemandesAutorisation

getAggregationsAccessible :
Prend un login et renvoie les aggrégations auxquelles cet utilisateur a accès

insererDemandeCreationCompteEcole :
Prend un login Ecole et crée un nouveau CompteEnAttente en faisant les vérifications nécessaires.

insererMoyenne :
Elle prend un login et appelle la fonction recupererEtudiant pour mettre à jour ou lui ajouter la note dans la ressource qui est passé en paramètre.

recupererAggregation :
Renvoie les informations de l’agrégation dont le numéro est passé en parametre.

recupererLoginEtudiantAccessible :
Renvoie les logins des étudiants dont l’école (dont le login est passé en paramètre) a l’autorisation de voir le profil.

recupererMoyennes :
Prend un login étudiant et renvoie ses notes

supprimerAggregation :
Prend un numéro agrégation et la supprime

supprimerDemandeCreationCompte :
Prend un login et supprime la ligne de CompteEnAttente correspondante.

supprimerRegroupementAggregation :
Prend un numéro de regroupement et un numéro d’agrégation et le supprime de la table AggregationRegroupement.



ATTENTION : Il se peut qu'il y ait des changements notamment dans les noms, car nous avons travaillé jusqu'à la fin du sprint.
Surtout pour les procédures en lien avec les aggrégations car elles sont toujours en développement. 


