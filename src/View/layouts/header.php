<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="<?= BASE_URL ?>index.php" class="logo"><?= APP_NAME ?></a>
            <a href="<?= BASE_URL ?>index.php?action=create" class="btn btn-primary">+ Nouvelle tâche</a>
        </div>
    </header>
    <main class="container">
