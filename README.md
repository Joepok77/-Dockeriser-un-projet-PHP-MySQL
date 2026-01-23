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

# 3. Lancer MySQL
docker compose up -d db

# 4. Vérifier que MySQL est prêt (STATUS = healthy)
docker compose ps
```

## À propos du fichier .env

**Important** : Les mots de passe dans `.env` ne sont pas vérifiés — ils sont **créés** !

Quand vous lancez `docker compose up` pour la première fois :
- MySQL lit les variables `MYSQL_USER` et `MYSQL_PASSWORD`
- MySQL **crée** cet utilisateur avec ce mot de passe
- Vous pouvez donc mettre n'importe quel mot de passe, c'est vous qui le définissez

> Le fichier `.env` n'est jamais versionné (présent dans `.gitignore`) pour des raisons de sécurité.

## Commandes Docker essentielles

| Commande | Description |
|----------|-------------|
| `docker compose up -d db` | Démarrer MySQL |
| `docker compose logs -f db` | Voir les logs MySQL |
| `docker compose ps` | Vérifier l'état des conteneurs |
| `docker compose down` | Arrêter (conserve les données) |
| `docker compose down -v` | Arrêter + supprimer les données |

## Tester MySQL

```bash
# Vérifier que la base et les tables existent
docker compose exec db mysql -u taskuser -ptaskpassword taskmanager -e "SHOW TABLES;"

# Résultat attendu :
# +-----------------------+
# | Tables_in_taskmanager |
# +-----------------------+
# | tasks                 |
# +-----------------------+
```

## Structure du projet

```
sujet1_Dockeriser/
├── public/                 
│   ├── index.php
│   ├── .htaccess
│   ├── css/
│   └── js/
├── src/                     
│   ├── App.php
│   ├── config/
│   ├── Controller/
│   ├── Model/
│   └── View/
├── database/
│   ├── Database.php        
│   └── init.sql            
├── docker-compose.yml       
├── .env.example             
└── .env                     
```

## Troubleshooting

### Port 3306 déjà utilisé
```
Error: bind: address already in use
```
**Solution** : Modifier `MYSQL_PORT=3307` dans `.env`

### MySQL ne démarre pas
```bash
# Voir les logs détaillés
docker compose logs db

# Reset complet et relancer
docker compose down -v
docker compose up -d db
```

### Vérifier le healthcheck
```bash
docker compose ps
# La colonne STATUS doit afficher "(healthy)"
```
