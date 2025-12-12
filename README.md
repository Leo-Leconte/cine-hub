# Projet Ciné-Hub

## But du projet 

Le but de ce projet est de faire une application web qui permet de gérer des films, les afficher, les lister, les modifier et les créer.

## Technologies 

- Laravel : gérer l'application web
- Podman : executer l'app
- PostgresSQL : le système de base de données
- TailwindCSS : le css qu'on utilise
- Node : exécuter le css dans un container à part

## Membres du projet

- Shun Lembrez (Chef de projet)
- Léo Leconte
- Maxence Lawniczak
- Nahel Delille

## Répartition des tâches 

### Jalon 1 : Base du projet 

| Membre            | Tâches                                                                                            | Ticket en lien        |
|-------------------|---------------------------------------------------------------------------------------------------|-----------------------|
| Shun Lembrez      | Ajout de node à podman, Structure du projet améliorée, FilmController(afficher la liste des film) | #2, #8, #10, #11, #12 |
| Léo Leconte       | Système de base , Page statique d'accueil                                                         | #5, #6                |
| Maxence Lawniczak | Page statique de contact                                                                          | #4                    |
| Nahel Delille     | Maintenir le readme.md, Page statique de présentation                                             | #3, #7, #9            |

### Jalon 2 : CRUD
| Membre            | Tâches                                                                                                             | Ticket en lien |
|-------------------|--------------------------------------------------------------------------------------------------------------------|----------------|
| Shun Lembrez      | Gestion des erreurs et validation des données.Affichage du résultat à chaque opération| #18, #19       |
| Léo Leconte       | Créer les routes pour les opérations CRUD. Modification de la table FILMS et des routes. Modification du README    | #13, #14, #22  |
| Maxence Lawniczak | Développement des vues. Affichage de l'affiche du film                                                             | #16, #17       |
| Nahel Delille     | Mettre en place le contrôleur pour gérer les requêtes. Développement des vues. Critere de selection selon les titres | #17, #15, #20  |

### Jalon 3 : Accès sécurisé au projet
| Membre            | Tâches                                                                           | Ticket en lien  |
|-------------------|----------------------------------------------------------------------------------|-----------------|
| Shun Lembrez      | (SWERC) Mail en cours , Gestion erreur                                           | x               |
| Léo Leconte       | Champs name divisé en nom prenom , Mail en cours                                 | #25             |
| Maxence Lawniczak | Vue forgot mdp reset mdp , style , profil utilisateur , formulaire de navigation | #24 #26 #30     |
| Nahel Delille     | import de fortify , config , passwordnotification                                | #23 #28 #29 #32 |


### Jalon 4 : Contrôle des accès au projet
| Membre            | Tâches                                                               | Ticket en lien |
|-------------------|----------------------------------------------------------------------|----------------|
| Shun Lembrez      | Gestion des films , policy                                           | #36            |
| Léo Leconte       | Création d'une gate, gestion des rôles et perms (middleware)         | #34 #35        |
| Maxence Lawniczak | Gestion des utilisateurs                                             | #37            |
| Nahel Delille     | Adaptation des tables existantes et création de la table commentaire | #33            |


### Jalon 5 : Base de données CinéHub
| Membre            | Tâches                               | Ticket en lien |
|-------------------|--------------------------------------|----------------|
| Shun Lembrez      | Gestion commentaires                 | #44            |
| Léo Leconte       | Base de données                      | #38            |
| Maxence Lawniczak | Gestion des médias                   | #37            |
| Nahel Delille     | Base de données , Gérer vues acteurs | #38 #43        |
