# TaskManager - Application PHP/MySQL avec Docker

Application de gestion de tâches (CRUD) en PHP avec architecture MVC, dockerisée.

## Prérequis

- **Docker** et **Docker Compose** installés
- **PHP 8.0+** (optionnel, pour tester l'app sans Docker)
- **VSCode** avec l'extension [PHP Server](https://marketplace.visualstudio.com/items?itemName=brapifra.phpserver) (optionnel)

## Lancement rapide

```bash
# 1. Cloner le projet
git clone https://github.com/Joepok77/-Dockeriser-un-projet-PHP-MySQL.git
cd sujet1_Dockeriser

# 2. Créer le fichier .env à partir du template
cp .env.example .env

# 3. Lancer l'application (MySQL + PHP/Apache)
docker compose up -d

# 4. Vérifier que tout tourne (STATUS = healthy / Up)
docker compose ps
```

**Accéder à l'application :** http://localhost:8080

## À propos du fichier .env

**Important** : Les mots de passe dans `.env` ne sont pas vérifiés — ils sont **créés** !

Quand vous lancez `docker compose up` pour la première fois :

- MySQL lit les variables `MYSQL_USER` et `MYSQL_PASSWORD`
- MySQL **crée** cet utilisateur avec ce mot de passe
- Vous pouvez donc mettre n'importe quel mot de passe, c'est vous qui le définissez

> Le fichier `.env` n'est jamais versionné (présent dans `.gitignore`) pour des raisons de sécurité.

## Commandes Make

Le projet inclut un Makefile pour simplifier l'utilisation :

| Commande | Description |
|----------|-------------|
| `make up` | Démarrer tous les services |
| `make down` | Arrêter les services |
| `make logs` | Voir les logs en temps réel |
| `make reset` | Reset complet (arrêt + suppression volumes + relance) |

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
sujet1_Dockeriser/
├── public/                  # Point d'entrée web (DocumentRoot)
│   ├── index.php
│   ├── .htaccess
│   ├── css/
│   └── js/
├── src/                     # Code source PHP (MVC)
│   ├── App.php
│   ├── config/
│   ├── Controller/
│   ├── Model/
│   └── View/
├── database/
│   ├── Database.php
│   └── init.sql             # Script d'initialisation SQL
├── Dockerfile               # Image PHP/Apache personnalisée
├── docker-compose.yml       # Configuration des services
├── Makefile                 # Commandes courtes
├── reset.sh                 # Script de reset complet
├── .env.example             # Template des variables
└── .env                     # Variables d'environnement (non versionné)
```

## Troubleshooting

### Port 3306 déjà utilisé

```
Error: bind: address already in use
```

**Solution** : Modifier `MYSQL_PORT=3307` dans `.env`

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
