SHAREDOCS

Plateforme web développée avec Laravel dédiée au partage centralisé et sécurisé de documents éditoriaux et institutionnels (revues de presse, bulletins d'information et publications thématiques) classés par thématiques (politique, économique, sociopolitique, etc.) et accessibles à un groupe d'utilisateurs structuré par rôles et habilitations.

🎯 Objectif du projet

Faciliter la diffusion rapide, structurée et contrôlée de documents récurrents organisés par thématiques (politique, économique, sociopolitique, etc.) à différents niveaux d'utilisateurs, tout en garantissant une authentification fiable par e-mail et une gestion claire des droits d'accès et de contribution.

✨ Fonctionnalités principales

Classement thématique des documents : organisation des revues de presse, bulletins d'infos et publications similaires selon des thèmes tels que politique, économique et sociopolitique.

Authentification par code de vérification (OTP par e-mail) : connexion sécurisée via l'adresse e-mail de l'utilisateur avec envoi d'un code de vérification unique.

Gestion des rôles utilisateurs : classification des comptes selon différents profils et groupes (Admin, Membre d'honneur, Direction, Membre).

Consultation et téléchargement de documents : accès aux fichiers par thématique, avec possibilité de téléchargement direct et suivi du statut de mise en ligne selon les droits attribués.

Gestion des habilitations (ajout, modification, suppression, etc.) : contrôle des permissions via un système de rôles et d'habilitations individuelles attribuées aux utilisateurs.

🗄️ Architecture de la base de données & migrations

La base de données relationnelle est structurée autour des tables et vues suivantes, accompagnées de migrations Laravel dédiées :

Tables principales :

folders : gestion des dossiers thématiques (ex. Socio-Politique, Economie) et de leurs descriptions.

fichiers : métadonnées des documents (nom, path, date_creation, mis_en_ligne, statut online), rattachés à un dossier (folder_id) et à un utilisateur (user_id).

users : informations des utilisateurs (nom_prenoms, fonction, entreprise, email, password, telephone), statut d'activation (active), jeton/code de connexion (login_token), compteur de connexions (count_login) et rattachement à un groupe (groupes_id).

groupes : groupes/rôles utilisateurs (Admin, Membre d'honneur, Direction, Membre).

permissions & permission_user : gestion des permissions spécifiques (ex. Ecriture, Suppression, Procuration) associées aux utilisateurs.

Vues SQL (intégrées via migrations) :

fichier_dossiers : vue consolidant les informations des fichiers avec le nom du dossier thématique (nom_folder) associé.

user_groups : vue regroupant les informations des utilisateurs avec le titre de leur groupe (titre).

🛠️ Stack technique

Framework backend : Laravel (PHP)

Base de données : MySQL / MariaDB (avec migrations Laravel et vues SQL)

Interface / Front-end : [À préciser : ex. Blade / Bootstrap / Tailwind CSS]

Messagerie / Envoi de codes : [À préciser : ex. SMTP / service mail Laravel]

Stockage des fichiers : [À préciser : ex. stockage local sécurisé / disque storage Laravel]

🔐 Sécurité et exploitation

Vérification d'identité par e-mail : validation de l'accès via un code envoyé sur la boîte e-mail de l'utilisateur (login_token) et suivi d'activation des comptes.

Contrôle d'accès basé sur les rôles et habilitations : séparation des profils utilisateurs et gestion granulaire des permissions (Ecriture, Suppression, Procuration, etc.) ainsi que des contraintes relationnelles en base.

Hygiène du dépôt et configuration : exclusion des fichiers sensibles (.env, clés, identifiants et fichiers utilisateurs locaux) du contrôle de version.

🚀 Installation locale (aperçu)

Cloner le dépôt :

git clone [URL_DU_DEPOT_SHAREDOCS]
cd [NOM_DU_DOSSIER]


Installer les dépendances PHP (et front-end si applicable) :

composer install


Configurer l'environnement :

cp .env.example .env
php artisan key:generate


Configurer la base de données et l'envoi d'e-mails dans le fichier .env, puis lancer les migrations (tables et vues) :

php artisan migrate


📸 Aperçu

Ajoutez ici 2 à 3 captures d'écran anonymisées (connexion par code e-mail, classement par thèmes politique/économique/sociopolitique, gestion des rôles/permissions et téléchargement de fichiers) dans un dossier docs/ ou screenshots/.

👤 Auteur

Kacou Daniel Perez — Développeur Web, Création de Contenu & Sécurité Systèmes