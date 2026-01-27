# TaskManager - Application PHP/MySQL avec Docker

Application de gestion de tâches (CRUD) en PHP avec architecture MVC, entièrement dockerisée avec support des environnements dev et prod.

## Description du projet

Ce projet est une application web de gestion de tâches développée en **PHP 8.2** avec une architecture **MVC** (Model-View-Controller). L'application permet de :
- ✅ Créer, lire, modifier et supprimer des tâches (CRUD complet)
- 🔄 Basculer le statut des tâches (pending, in_progress, completed)
- 🎯 Définir des priorités (low, medium, high)
- 📊 Visualiser la liste complète des tâches

### Architecture technique

- **Frontend** : HTML5, CSS3, JavaScript vanilla
- **Backend** : PHP 8.2 avec architecture MVC
- **Base de données** : MySQL 8.0
- **Serveur web** : Apache 2.4 avec mod_rewrite
- **Containerisation** : Docker & Docker Compose
- **Orchestration** : Makefile pour simplifier les commandes

## Prérequis

- **Docker** (v20.10+) et **Docker Compose** (v2.0+) installés
- **Make** (optionnel, pour utiliser le Makefile)
- **Git** pour cloner le projet

## Lancement rapide

### Environnement de développement

```bash
# 1. Cloner le projet
git clone https://github.com/Joepok77/-Dockeriser-un-projet-PHP-MySQL.git
cd -Dockeriser-un-projet-PHP-MySQL

# 2. Créer le fichier .env à partir du template
cp .env.example .env

# 3. Lancer l'application en mode développement
make up
# ou : docker compose -f docker-compose.dev.yml up -d

# 4. Vérifier que tout tourne (STATUS = healthy / Up)
docker compose -f docker-compose.dev.yml ps
```

**Accéder à l'application :** http://localhost:8080

### Environnement de production

```bash
# Lancer l'application en mode production
make prod-up
# ou : docker compose -f docker-compose.prod.yml up -d --build
```

**Accéder à l'application :** http://localhost:80

## À propos du fichier .env

**Important** : Les mots de passe dans `.env` ne sont pas vérifiés — ils sont **créés** !

Quand vous lancez `docker compose up` pour la première fois :

- MySQL lit les variables `MYSQL_USER` et `MYSQL_PASSWORD`
- MySQL **crée** cet utilisateur avec ce mot de passe
- Vous pouvez donc mettre n'importe quel mot de passe, c'est vous qui le définissez

> Le fichier `.env` n'est jamais versionné (présent dans `.gitignore`) pour des raisons de sécurité.

## Commandes Make

Le projet inclut un Makefile pour simplifier l'utilisation :

### Environnement de développement (par défaut)

| Commande | Description |
|----------|-------------|
| `make up` | Démarrer les services en mode développement (port 8080) |
| `make down` | Arrêter les services de développement |
| `make logs` | Voir les logs en temps réel |
| `make reset` | Reset complet (arrêt + suppression volumes + relance) |

### Environnement de production

| Commande | Description |
|----------|-------------|
| `make prod-up` | Démarrer les services en mode production (port 80) |
| `make prod-down` | Arrêter les services de production |
| `make prod-logs` | Voir les logs en temps réel (prod) |
| `make prod-reset` | Reset complet prod (arrêt + suppression volumes + relance) |

## Commandes Docker essentielles

| Commande | Description |
|----------|-------------|
| `docker compose up -d` | Démarrer tous les services |
| `docker compose up -d --build` | Démarrer + reconstruire les images |
| `docker compose logs -f` | Voir les logs de tous les services |
| `docker compose logs -f app` | Voir les logs de l'app PHP |
| `docker compose logs -f db` | Voir les logs MySQL |
| `docker compose ps` | Vérifier l'état des conteneurs |
| `docker compose down` | Arrêter (conserve les données) |
| `docker compose down -v` | Arrêter + supprimer les données |

## Structure du projet

```
-Dockeriser-un-projet-PHP-MySQL/
├── public/                      # Point d'entrée web (DocumentRoot)
│   ├── index.php                # Routeur principal
│   ├── .htaccess                # Règles de réécriture Apache
│   ├── css/
│   │   └── style.css            # Styles de l'application
│   └── js/
│       └── app.js               # Scripts côté client
├── src/                         # Code source PHP (Architecture MVC)
│   ├── App.php                  # Bootstrap de l'application
│   ├── config/
│   │   └── config.php           # Configuration (DB, environnement)
│   ├── Controller/
│   │   └── TaskController.php   # Contrôleur des tâches (CRUD)
│   ├── Model/
│   │   └── Task.php             # Modèle Task (ORM simple)
│   └── View/
│       ├── layouts/             # Templates réutilisables
│       │   ├── header.php
│       │   └── footer.php
│       └── tasks/               # Vues spécifiques aux tâches
│           ├── index.php        # Liste des tâches
│           └── form.php         # Formulaire création/édition
├── database/
│   ├── Database.php             # Classe de connexion PDO
│   └── init.sql                 # Script d'initialisation SQL + données de test
├── Dockerfile                   # Image PHP/Apache pour développement
├── Dockerfile.prod              # Image optimisée pour production
├── docker-compose.dev.yml       # Configuration dev (port 8080, volumes bind)
├── docker-compose.prod.yml      # Configuration prod (port 80, code copié)
├── Makefile                     # Commandes simplifiées
├── reset.sh                     # Script de reset complet
├── .env.example                 # Template des variables d'environnement
└── .env                         # Variables d'environnement (non versionné)
```

## Différences Dev vs Prod

### Environnement de développement (`docker-compose.dev.yml`)

- **Port** : 8080 (pour ne pas confliquer avec d'autres services)
- **Volumes** : Bind mounts pour hot-reload (modifications en temps réel)
- **Restart policy** : `unless-stopped` (ne redémarre pas automatiquement)
- **Dockerfile** : `Dockerfile` (basique, sans optimisations)
- **Usage** : Développement local avec rechargement automatique

### Environnement de production (`docker-compose.prod.yml`)

- **Port** : 80 (port standard HTTP)
- **Volumes** : Code copié dans l'image (pas de bind mounts)
- **Restart policy** : `always` (redémarrage automatique)
- **Dockerfile** : `Dockerfile.prod` avec :
  - Installation de curl pour healthcheck
  - Code copié dans l'image (immuable)
  - Permissions sécurisées (www-data)
  - Configuration PHP production (logs, pas d'affichage erreurs)
  - Healthcheck HTTP intégré
- **Usage** : Déploiement en environnement de production

## Architecture Docker

### Services

#### Service `db` (MySQL 8.0)

- Image officielle MySQL 8.0
- Initialisation automatique avec `init.sql`
- Healthcheck avec `mysqladmin ping`
- Volume persistant pour les données (`mysql_data_dev` / `mysql_data_prod`)
- Charset UTF-8 (utf8mb4)

#### Service `app` (PHP 8.2 + Apache)

- Image personnalisée basée sur `php:8.2-apache`
- Extensions PHP : PDO, PDO MySQL
- Mod_rewrite Apache activé
- DocumentRoot pointant vers `/var/www/html/public`
- Dépend du service `db` (condition : `service_healthy`)
- Variables d'environnement pour la connexion DB

### Images Docker

#### `Dockerfile` (Développement)

```dockerfile
- Base : php:8.2-apache
- Extensions : pdo, pdo_mysql
- Apache mod_rewrite activé
- DocumentRoot : /var/www/html/public
- AllowOverride All (pour .htaccess)
```

#### `Dockerfile.prod` (Production)

```dockerfile
- Base : php:8.2-apache
- Extensions : pdo, pdo_mysql
- Outils : curl (pour healthcheck)
- Code copié et immuable
- Permissions : www-data:www-data
- Configuration PHP production
- Healthcheck HTTP intégré
```

## Troubleshooting

### Port 3306 déjà utilisé (MySQL)

```
Error: bind: address already in use (port 3306)
```

**Solution** : Modifier `MYSQL_PORT=3307` dans `.env`

### Port 8080 ou 80 déjà utilisé

**Solution** : Modifier le mapping de port dans `docker-compose.dev.yml` ou `docker-compose.prod.yml`

```yaml
ports:
  - "8081:80"  # au lieu de 8080:80
```

### Les modifications ne sont pas prises en compte

**En dev** : Vérifiez que les volumes bind mounts sont bien configurés

**En prod** : Vous devez reconstruire l'image car le code est copié

```bash
make prod-rebuild
```

### Erreur de connexion à la base de données

1. Vérifiez que le conteneur MySQL est "healthy" : `docker compose ps`
2. Vérifiez les variables dans `.env`
3. Consultez les logs : `make dev-logs` ou `docker compose logs db`

### Reset complet de l'environnement

```bash
make reset        # Environnement dev
make prod-reset   # Environnement prod
```

## Commandes Docker détaillées

### Développement

| Commande | Description |
|----------|-------------|
| `docker compose -f docker-compose.dev.yml up -d` | Démarrer en arrière-plan |
| `docker compose -f docker-compose.dev.yml up -d --build` | Reconstruire et démarrer |
| `docker compose -f docker-compose.dev.yml logs -f` | Voir tous les logs |
| `docker compose -f docker-compose.dev.yml logs -f app` | Logs de l'app PHP |
| `docker compose -f docker-compose.dev.yml logs -f db` | Logs MySQL |
| `docker compose -f docker-compose.dev.yml ps` | État des conteneurs |
| `docker compose -f docker-compose.dev.yml down` | Arrêter (conserve les données) |
| `docker compose -f docker-compose.dev.yml down -v` | Arrêter + supprimer volumes |
| `docker compose -f docker-compose.dev.yml restart` | Redémarrer les services |
| `docker compose -f docker-compose.dev.yml exec app bash` | Shell dans le conteneur app |
| `docker compose -f docker-compose.dev.yml exec db mysql -u root -p` | MySQL CLI |

### Production

| Commande | Description |
|----------|-------------|
| `docker compose -f docker-compose.prod.yml up -d --build` | Démarrer avec build |
| `docker compose -f docker-compose.prod.yml logs -f` | Voir tous les logs |
| `docker compose -f docker-compose.prod.yml ps` | État des conteneurs |
| `docker compose -f docker-compose.prod.yml down` | Arrêter (conserve les données) |
| `docker compose -f docker-compose.prod.yml restart` | Redémarrer les services |

##  Sécurité

### Bonnes pratiques implémentées

- ✅ Fichier `.env` non versionné (`.gitignore`)
- ✅ Configuration PHP production (pas d'affichage d'erreurs)
- ✅ Permissions correctes (www-data)
- ✅ Healthchecks pour surveiller l'état des services
- ✅ Restart policy en production
- ✅ Code immuable en production (copié dans l'image)

### Recommandations additionnelles pour production réelle

- 🔒 Utiliser HTTPS avec certificats SSL/TLS
- 🔒 Changer tous les mots de passe par défaut
- 🔒 Limiter les accès réseau (pas de port 3306 exposé)
- 🔒 Utiliser Docker secrets pour les données sensibles
- 🔒 Mettre en place des backups automatiques de la base
- 🔒 Configurer un reverse proxy (Nginx, Traefik)
- 🔒 Scanner les images pour les vulnérabilités

## Tests et validation

### Vérifier le bon fonctionnement

```bash
# 1. Vérifier que les conteneurs sont UP et healthy
make ps
docker compose -f docker-compose.dev.yml
# 2. Tester l'accès à l'application
curl http://localhost:8080  # Dev
curl http://localhost:80    # Prod

# 3. Vérifier les logs
make dev-logs

# 4. Tester la connexion MySQL
docker compose -f docker-compose.dev.yml exec db mysql -u taskuser -p -e "SHOW DATABASES;"
```

##  Fonctionnalités de l'application

### CRUD complet

- **Create** : Ajouter une nouvelle tâche avec titre, description, statut et priorité
- **Read** : Afficher la liste de toutes les tâches
- **Update** : Modifier une tâche existante
- **Delete** : Supprimer une tâche
- **Toggle** : Basculer rapidement le statut d'une tâche

### Statuts disponibles

- `pending` : En attente
- `in_progress` : En cours
- `completed` : Terminée

### Priorités

- `low` : Basse
- `medium` : Moyenne
- `high` : Haute

##  Déploiement

### Sur un serveur de production

```bash
# 1. Cloner le projet sur le serveur
git clone <repo-url>
cd -Dockeriser-un-projet-PHP-MySQL

# 2. Configurer les variables d'environnement
cp .env.example .env
# Éditer .env avec des valeurs sécurisées

# 3. Lancer en production
make prod-up

# 4. Vérifier le déploiement
make ps
make prod-logs
```


### Port 8080 déjà utilisé

Modifier le port dans `docker-compose.yml` :

```yaml
ports:
  - "8081:80"  # Changer 8080 en 8081
```

### MySQL ne démarre pas

```bash
# Voir les logs détaillés
docker compose logs db

# Reset complet et relancer
docker compose down -v
docker compose up -d
```

### L'application ne se connecte pas à MySQL

Vérifier que :

1. MySQL est healthy : `docker compose ps`
2. Les variables dans `.env` correspondent entre `MYSQL_*` et `DB_*`
3. `DB_HOST=db` (nom du service, pas localhost)

### CSS ne charge pas

Vérifier que `BASE_URL=/` dans `.env` (pas `/public/`)

---

## Commandes testées après l'oral

Voici les captures d'écran des commandes Docker exécutées pour démontrer le bon fonctionnement du projet :

### Entrer dans un conteneur et voir les variables d'environnement

`docker exec -it taskmanager_app_dev bash` puis `ls` et `env`

![docker exec + env](public/images/01-docker.png)

### Volumes Docker

`docker volume ls`

![docker volume ls](public/images/02-docker.png)

### Réseaux Docker

`docker network ls`

![docker network ls](public/images/03-docker.png)

### Statistiques des conteneurs (CPU, RAM)

`docker stats --no-stream`

![docker stats](public/images/04-docker.png)

### Utilisation disque Docker

`docker system df`

![docker system df](public/images/05-docker.png)

### Scan de sécurité de l'image

`docker scout cves sujet1_dockeriser-app`

![docker scout cves](public/images/06-docker.png)

### Requête MySQL dans le conteneur

`docker compose -f docker-compose.dev.yml exec db mysql -u taskuser -ptaskpassword taskmanager -e "SELECT COUNT(*) FROM tasks;"`

![mysql query](public/images/07-docker.png)

### Adminer - Interface web d'administration MySQL (optionnel)

Accès : <http://localhost:8081>

Connexion avec les identifiants du fichier `.env` :

- **Serveur** : `db`
- **Utilisateur** : valeur de `MYSQL_USER` (ex: taskuser)
- **Mot de passe** : valeur de `MYSQL_PASSWORD` (ex: taskpassword)
- **Base de données** : valeur de `MYSQL_DATABASE` (ex: taskmanager)

![Adminer](public/images/adminer_docker_sujet_1.png)
