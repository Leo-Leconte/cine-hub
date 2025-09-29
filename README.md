# TP Laravel

Ce TP est vide.  
Il sert juste à tester que l'environnement de développement est correctement configuré.  
Il utilise Laravel 12, il est configuré pour utiliser une base de données PostgreSQL.

Les fichiers :
- `.env.example` : configuration de l'application
- `Dockerfile` : configuration de l'image Docker (ou podman) pour un conteneur PHP
- `docker-compose.yml` : configuration des services (PHP, PostgreSQL, Nginx)
- `docker/nginx/nginx.conf` : configuration de Nginx

Pour démarrer l'application, il faut copier le fichier `.env.example` en `.env` et modifier les paramètres de connexion à la base de données si nécessaire.
Puis lancer la commande suivante :
```bash
podman-compose up -d --build
```
Ensuite, il faut installer les dépendances avec Composer :
```bash
podman-compose exec app composer install
```
Puis générer la clé de l'application :
```bash
podman-compose exec app php artisan key:generate
```
Enfin, il faut exécuter les migrations pour créer les tables dans la base de données :
```bash
podman-compose exec app php artisan migrate
```
L'application est ensuite accessible à l'adresse [http://localhost:8000](http://localhost:8000).

