# sae3a-base

Dépôt de base pour le projet **SAE3A** du groupe Jikaku.

## 1 - Tutoriel pour l'installation du serveur

Suivez les étapes ci-dessous pour installer et configurer le serveur.
Toutes les instructions sont écrites à la suite plus bas pour tout copier-coller.

### Étapes d'installation

1. **Cloner le repository**  
   Ouvrez votre terminal et clonez le projet :
   ```bash
   git clone git@gitlabinfo.iutmontp.univ-montp2.fr:sae3a/projets/canoc-deboissesont-dipasqualem-escethe/sae3a-base.git
   cd sae3a-base
   ```

2. **Donner les droits à Apache2 pour le dossier `temp`**  
   Pour que le serveur Web puisse écrire dans le dossier `temp` :
   ```bash
   sudo chown -R www-data temp/
   ```

3. **Mettre à jour la liste des paquets**
   ```bash
   sudo apt update
   ```

4. **Installer le framework Bootstrap et ses dépendances**
   ```bash
   sudo apt install nodejs npm
   npm install bootstrap@5.3.3
   ```

5. **Installer Composer et les dépendances PHP avec Composer**  
   Installe automatiquement PHPMailer et SimpleXLSX à partir du `require` dans le fichier `composer.json`
   ```bash
   sudo apt install composer
   composer install
   sudo apt install php-xml #dependance pour composer
   ```

6. **Installer Sass (CSS moderne)**
    ```bash
   npm install sass --save-dev 
   ```

7. **Installer PHP-GD**
    ```bash
   sudo apt install php-gd
    ```

  ### Liste de toutes les instructions :
  ```bash
    git clone git@gitlabinfo.iutmontp.univ-montp2.fr:sae3a/projets/canoc-deboissesont-dipasqualem-escethe/sae3a-base.git
    cd sae3a-base
    sudo chown -R www-data:www-data temp/
    sudo apt update
    sudo apt install nodejs npm
    npm install bootstrap@5.3.3
    sudo apt install composer
    composer install
    npm install sass --save-dev
    sudo apt install php-xml
    sudo apt install php-gd
  ```


## 2 - Url du Serveur

Accédez au projet via l'URL de l'iut sur le compte de **CANO Corentin** : [Cliquez Ici](https://webinfo.iutmontp.univ-montp2.fr/~canoc/SAE3A/web/controleurFrontal.php)

## 3 - Identifiants pour chaque rôle

Les logins et mdp sont identiques entre eux.

| Rôles          | Login et Mot de Passe |
|----------------|-----------------------|
| Administrateur | `Administrateur`      |
| Ecole          | `Ecole`               |
| Etudiant       | `Etudiant`            |
| Professeur     | `Professeur`          |
---

## 4 - Fonctionnalités présentes

### Fonctionnalités Générales

- **Mise en page** ergonomique et adaptée à la charte graphique de l'Université de Montpellier sur tout le site. Le site est également **responsive**, permettant une utilisation fluide sur différentes plateformes (ordinateurs, tablettes, smartphones).

---

- Page d'**authentification** ("Se Connecter") : avec connexion classique et fonctionnalités :
    - Montrer/cacher le mot de passe.
    - Réinitialisation du mot de passe via un lien envoyé par mail.

---

- **Créer un compte École** ("Créer un compte") : Permet d'envoyer une demande de création de compte École. Le formulaire inclut des champs pour le mail (avec validation via un lien), le nom de l'école, le nom de la formation représentée, ainsi que les coordonnées du représentant. Une fois envoyé, un administrateur doit valider ou refuser la demande.

---

- **Exportation des rapports** : Tous les utilisateurs peuvent exporter les avis de poursuite d'études au format PDF. Les Écoles peuvent uniquement exporter les rapports des étudiants ayant accepté leur demande d'accès.

---

### Fonctionnalités Administrateur

- **Liste des profils de tous les Étudiants** ("Liste des étudiants") : Affiche le prénom, le nom, le numéro étudiant, le mail et un bouton d'accès au profil.
    - Permet de visualiser les ressources, moyennes, vœux et avis de poursuite d'études de chaque étudiant.
    - Possibilité de trier la liste par catégories (données, agrégations, avis de poursuite d'études) ou d'appliquer un filtre basé sur une chaîne de caractères ou les parcours des étudiants via une case à cocher.

---

- **Importation des Notes** dans la base de données à partir d'un fichier Excel contenant les notes des étudiants récupéré depuis SCODOC ("**Importer des Notes**") :
    - Un algorithme traite les données pour calculer les moyennes des ressources, SAE, stages, portfolios, en tenant compte des parcours et sans créer de doublons.
    - Une barre de chargement affiche la progression de l'importation (pouvant prendre plusieurs minutes).

---

- **Gestion des demandes de création de comptes** Écoles ("Demande de création de compte") :
    - Permet d'accepter ou de refuser une demande.
    - Envoie un mail de notification à l'École pour l'informer de la décision.

---

- **Configuration des échelles d'évaluation** : Les administrateurs peuvent définir des seuils pour les avis automatiques en fonction des agrégations et des notes. Ces avis sont visibles uniquement par les administrateurs et les professeurs.

---

- **Gestion des utilisateurs** : Les administrateurs peuvent créer des comptes administrateurs et professeurs. Ils peuvent également supprimer tout type de compte.

---

### Fonctionnalités École

- **Recevoir un mail** lors de l'acceptation ou du refus de sa demande de création de compte.

---

- **Liste des profils de tous les Étudiants** :
    - Avant consultation, les Écoles doivent demander l'accès au profil d'un étudiant via un bouton dédié. Cette demande génère un mail envoyé à l'étudiant.
    - Une fois l'accès accordé par l'étudiant, l'École peut visualiser son profil, y compris ses notes et agrégations spécifiques.
    - Possibilité de trier la liste des étudiants par catégories (données, agrégations, avis de poursuite d'études).
    - Possibilité d'appliquer un filtre pour afficher uniquement les étudiants auxquels l'École a accès.

---

- **Créer des agrégations personnalisées** : Les Écoles peuvent calculer des moyennes pondérées à partir des données accessibles, pour leur propre usage.

---

### Fonctionnalités Étudiant

- **Consulter son propre profil** ("Profil") : Permet de voir ses notes, ses agrégations et ses avis de poursuite d'études.

---

- **Recevoir un mail de notification** lorsqu'une École demande l'accès à son profil.

---

- **Gérer les demandes d'accès au profil** ("Demandes d'Accès") :
    - Accepter ou refuser les demandes d'Écoles souhaitant accéder à leurs données.

---

- **Créer des agrégations personnalisées** : Les étudiants peuvent calculer des moyennes pondérées à partir de leurs propres notes, accessibles uniquement à eux-mêmes.

---

### Fonctionnalités Professeurs

- **Consultation des données des étudiants** :
    - Accès aux notes, agrégations et avis automatiques des étudiants pour un rôle consultatif uniquement.
    - Possibilité de trier la liste des étudiants par catégories (données, agrégations, avis de poursuite d'études).

---

- **Créer des agrégations personnalisées** : Les professeurs peuvent créer des agrégations pour leur usage personnel.

---


## 5 - Technologies utilisées

- **Bootstrap** : Framework CSS pour simplifier la programmation de l'ergonomie du site.

- **Composer** : Utilisé pour gérer les dépendances PHP, notamment :
    - **PHPMailer** : Pour l'envoi des mails.
    - **SimpleXLSX** : Pour la lecture des fichiers Excel.

- **Node Package Manager (npm)** : Utilisé pour gérer les modules front-end, notamment :
    - **Bootstrap 5.3.3** : Version du framework CSS utilisé.
    - **Sass 1.83.1** : Préprocesseur CSS pour écrire des styles maintenables et optimisés.

- **Technologies integrées au projet** :
    - **PdfGenerator** : Génération des rapports PDF.
    - **Composer** : Gestion des dépendances PHP.
    - **Npm** : Gestion des dépendances front-end.


## 6 - Répartition du travail

Les contributions mentionnées pour chaque personne concernent les fonctionnalités où leur implication a été la plus significative. 
Cependant, d'autres membres de l'équipe ont également participé à certaines de ces fonctionnalités. 
Il est important de noter que chaque membre a contribué à d'autres parties du projet, mais cette section met en avant leurs contributions principales.

### Corentin CANO
- **Pourcentage du code PHP :** 32%
- **Principales contributions :**
    - Développement du système et des fonctions liées aux emails (envoi, gestion, et notifications).
    - Mise en place et optimisation des filtres de tri pour la liste des étudiants.

### Théodore DE BOISSESON
- **Pourcentage du code PHP :** 32%
- **Principales contributions :**
    - Importation des notes
    - gestion des utilisateurs

### Matteo DI PASQUALE
- **Pourcentage du code PHP :** 32%
- **Principales contributions :**
    - Exportation des rapports au format PDF
    - Paramétrage de la génération des avis

### Emrys ESCETH N’ZI LOZAT
- **Pourcentage du code PHP :** 4%
- **Principales contributions :**
    - Affichage du profil étudiant