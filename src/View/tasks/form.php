<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1><?= isset($task['id']) ? 'Modifier la tâche' : 'Nouvelle tâche' ?></h1>

<form method="POST" action="<?= BASE_URL ?>index.php?action=<?= isset($task['id']) ? 'update&id=' . $task['id'] : 'store' ?>" class="form-card">

    <div class="form-group <?= isset($errors['title']) ? 'has-error' : '' ?>">
        <label for="title">Titre *</label>
        <input type="text" id="title" name="title" required
               value="<?= htmlspecialchars($task['title'] ?? '') ?>"
               placeholder="Que devez-vous faire ?">
        <?php if (isset($errors['title'])): ?>
            <span class="error"><?= $errors['title'] ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Détails (optionnel)"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
                <?php foreach (Task::getPriorities() as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($task['priority'] ?? 'medium') === $key ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if (isset($task['id'])): ?>
        <div class="form-group">
            <label for="status">Statut</label>
            <select id="status" name="status">
                <?php foreach (Task::getStatuses() as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($task['status'] ?? 'pending') === $key ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <?= isset($task['id']) ? 'Enregistrer' : 'Créer la tâche' ?>
        </button>
        <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
