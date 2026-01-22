# TaskManager - Application PHP/MySQL

Application de gestion de tâches (CRUD) en PHP avec architecture MVC.

## Prérequis

- **PHP 8.0+** installé sur la machine
- **VSCode** avec l'extension [PHP Server](https://marketplace.visualstudio.com/items?itemName=brapifra.phpserver)

## Structure du projet

```
sujet1_Dockeriser/
├── public/                 # Point d'entrée web (DocumentRoot)
│   ├── index.php           # Point d'entrée unique
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
├── src/                    # Code source PHP (MVC)
│   ├── App.php             # Bootstrap + Routeur
│   ├── config/
│   │   └── config.php      # Configuration (BDD, App)
│   ├── Controller/
│   │   └── TaskController.php
│   ├── Model/
│   │   └── Task.php
│   └── View/
│       ├── layouts/
│       │   ├── header.php
│       │   └── footer.php
│       └── tasks/
│           ├── index.php   # Liste des tâches
│           └── form.php    # Formulaire création/édition
└── database/
    ├── Database.php        # Classe de connexion PDO
    └── init.sql            # Script d'initialisation SQL
```

## Installation et lancement

### 1. Cloner/Télécharger le projet

```bash
git clone <url-du-repo>
cd sujet1_Dockeriser
```

### 2. Lancer le serveur PHP

**Option A : Avec VSCode (recommandé)**

1. Ouvrir le projet dans VSCode
2. Ouvrir le fichier `public/index.php`
3. Clic droit → **"PHP Server: Serve Project"**
4. Le navigateur s'ouvre automatiquement

**Option B : En ligne de commande**

```bash
cd public
php -S localhost:3000
```

### 3. Accéder à l'application

Ouvrir dans le navigateur :
```
http://localhost:3000/public/index.php
```

## Ce que vous devriez voir

L'application s'affiche avec :
- Un header "TaskManager" avec le bouton "+ Nouvelle tâche"
- Un message d'alerte jaune "Base de données non connectée" (normal sans MySQL)
- La section "Mes Tâches" avec le bouton "Créer ma première tâche"
- Un footer

**Note** : Sans base de données MySQL connectée, les fonctionnalités CRUD ne fonctionnent pas encore. L'interface s'affiche mais les données ne peuvent pas être enregistrées.

## Configuration

Le fichier `src/config/config.php` contient la configuration :

```php
// Base de données
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'taskmanager');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application
define('APP_NAME', 'TaskManager');
define('BASE_URL', '/public/');
```

## Prochaines étapes

La partie Docker (à venir) permettra de :
- Lancer MySQL automatiquement dans un conteneur
- Avoir la persistance des données
- Tout démarrer avec une seule commande : `docker compose up -d`
