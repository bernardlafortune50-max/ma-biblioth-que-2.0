📚 Gestion de Bibliothèque - Projet Web MVC PHP

Ce projet est une application web dynamique de gestion de bibliothèque permettant de gérer des lecteurs (CRUD complet : Création, Lecture, Modification, Suppression). Conçu en "PHP" en suivant l'architecture **MVC (Modèle-Vue-Contrôleur)**, il garantit une séparation claire entre la logique métier, la gestion des données et l'affichage.


- Fonctionnalités

Tableau de bord / Accueil : Interface d'accueil avec système de recherche de livres par titre ou auteur.
Gestion des Lecteurs (CRUD)** :
    * **Enregistrement (Create)** : Formulaire d'inscription d'un nouveau lecteur avec validation des données.
    * **Liste des lecteurs (Read)** : Affichage propre de tous les inscrits sous forme de tableau.
    * **Fiche Détail (Read single)** : Visualisation complète des informations d'un lecteur spécifique.
    * **Mise à jour (Update)** : Modification des informations d'un lecteur avec contrôle de l'unicité de l'adresse email.
    * **Suppression (Delete)** : Retrait d'un lecteur de la base avec message de confirmation de sécurité.
Validation de formulaires : Gestion des erreurs de saisie (champs requis, formats attendus, emails doublons).
Sécurité : Protection contre les failles XSS (via `htmlspecialchars`) et requêtes préparées avec PDO pour contrer les injections SQL.

---

Structure du Projet

L'organisation des fichiers respecte une structure MVC propre :

```text
├── index.php             # Routeur unique (Entrée de l'application)
├── connexion.php         # Initialisation de la connexion PDO à la base de données
├── controleur.php        # Logique de validation et traitement des requêtes
├── model.php             # Fonctions d'accès et d'interaction avec la base de données
├── database.sql          # Script SQL de création de la structure et des données d'exemple
│
├── css/
│   └── style.css         # Fiche de styles pour la mise en page
├── js/
│   └── script.js         # Scripts dynamiques côté client
│
└── vues/                 # Fichiers d'affichage HTML (Templates)
    ├── header.php        # Barre de navigation et en-tête commune
    ├── footer.php        # Pied de page
    ├── liste.php         # Affichage du tableau de tous les lecteurs
    ├── new_user.php      # Formulaire d'ajout d'un lecteur
    ├── modifier.php      # Formulaire de modification d'un lecteur
    └── details_user.php  # Page des détails d'un utilisateur

Technologies Utilisées

Backend : PHP 8.x (Programmation procédurale/modulaire orientée MVC)
Base de données : MySQL via l'API PDO
Frontend : HTML5, CSS3, JavaScript
Environnement de développement : Laragon 





 Auteur

Bernard Lafortune - [Mon GitHub](https://www.google.com/search?q=https://github.com/bernardlafortune50-max)

