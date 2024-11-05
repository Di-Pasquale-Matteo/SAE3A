# sae3a-base

Dépôt de base de votre SAE3A.

## 1 - Tutoriel pour l'installation du serveur

Se placer dans le dossier "public_html" puis

1. Cloner le repository
2. Donner les droits à Apache 2 pour le dossier temp
```bash
git clone git@gitlabinfo.iutmontp.univ-montp2.fr:sae3a/projets/canoc-deboissesont-dipasqualem-escethe/sae3a-base.git
cd sae3a-base
sudo chown -R www-data temp/
```

## 2 - Url du Serveur

Sur le compte de **CANOC Corentin** : [Cliquez Ici](https://webinfo.iutmontp.univ-montp2.fr/~canoc/SAE3A/web/controleurFrontal.php)

## 3 - Identifiants pour chaque rôle

Les logins et mdp sont identiques entre eux.

| Rôles          | Login et Mot de Passe |
|----------------|-----------------------|
| Administrateur | Administrateur        |
| Ecole          | Ecole                 |
| Etudiant       | Etudiant              |
| Enseignant     | Prof                  |
---

## 4 - Fonctionnalités présentes

### Fonctionnalités Générales

- **Mise en page** ergonomique et adaptée à la Chartre graphique de l'Université de Montpellier sur tout le site.
---

- Page d'**authentification** ("Se Connecter") : avec connection classique et fonctionnalité montrer/cacher Mot de Passe.
---

- **Créer un compte École** ("Créer un compte") : Envoie une demande pour la création d'un compte école. Avec en plus par rapport à l'authentification, un champ mail.
---

### Fonctionnalités Administrateur

- La **Liste des profils de tous les Étudiants** ("Liste des étudiants") : Avec Prénom, Nom, Numéro Étudiant, Mail et un bouton d'accès au profil.
  - Visualisation de n'importe quel Étudiant avec chacune de ses Ressources et Moyenne, ainsi que ses vœux et avis de poursuite d'études.
---

- L'**Importation des Notes** dans la BD à partir d'un fichier Excel contenant les notes des étudiants récupéré depuis SCODOC ("**Importer des Notes**") :
Cette page comporte un magnifique algorithme qui permet de récupérer toutes moyennes de Ressources, SAE, Stage, Portfolio, avec Parcours compris, cela sans avoir de doublons
  - La page comporte également une barre de chargement pour avoir un suivi de la progression de l'importation des notes (qui peut prendre plusieurs minutes).
---

- **Gestion des demandes de création de comptes** d'Écoles ("Demande de création de compte") : Permet d'Accepter ou Refuser la demande et envoie un mail pour notifier l'École.
---

### Fonctionnalités École

- **Recevoir un mail** lors de l'Acceptation ou Refus de sa demande de création de mail
---

- La **Liste des profils de tous les Étudiants** (comme Administrateur) :
  - Les Écoles doivent d'abord Demander l'Accès à un Étudiant avant de pouvoir consulter un profil. La demande se fait grâce à un bouton à la place de "Voir le profil" envoyant un mail à l'étudiant en question.
  - Visualiser le profil d'un étudiant ayant autorisé l'École.
---

### Fonctionnalités Étudiant

- **Consulter son propre profil** ("Profil") : Ses notes et ses avis de poursuite d'études.
---

- Recevoir un mail de notification demande d'accès à son profil de la part d'une École
---

- **Gérer les demandes d'accès au profil** ("Demandes d'Accès")
---

### Fonctionnalités Professeurs

Aucun code ni classe n'a été implementé mais l'architecture est prête à accueillir cela.