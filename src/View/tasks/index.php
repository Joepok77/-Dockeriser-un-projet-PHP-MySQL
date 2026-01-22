<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php if ($dbError): ?>
    <div class="alert alert-warning">
        <strong>Base de données non connectée</strong><br>
        <small><?= htmlspecialchars($dbError) ?></small><br><br>
        Lance <code>docker compose up -d</code> puis accède à <code>http://localhost:8080</code>
    </div>
<?php endif; ?>

<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<h1>Mes Tâches</h1>

<?php if (empty($tasks)): ?>
    <div class="empty">
        <p>Aucune tâche pour le moment.</p>
        <a href="<?= BASE_URL ?>index.php?action=create" class="btn btn-primary">Créer ma première tâche</a>
    </div>
<?php else: ?>
    <div class="task-list">
        <?php foreach ($tasks as $task): ?>
            <article class="task-card priority-<?= $task['priority'] ?> <?= $task['status'] === 'completed' ? 'completed' : '' ?>">
                <div class="task-content">
                    <h3 class="task-title"><?= htmlspecialchars($task['title']) ?></h3>
                    <?php if ($task['description']): ?>
                        <p class="task-desc"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                    <?php endif; ?>
                    <div class="task-meta">
                        <span class="badge badge-<?= $task['status'] ?>">
                            <?= Task::getStatuses()[$task['status']] ?>
                        </span>
                        <span class="badge badge-<?= $task['priority'] ?>">
                            <?= Task::getPriorities()[$task['priority']] ?>
                        </span>
                    </div>
                </div>
                <div class="task-actions">
                    <a href="<?= BASE_URL ?>index.php?action=toggle&id=<?= $task['id'] ?>" class="btn btn-sm btn-success" title="Changer statut">
                        <?= $task['status'] === 'completed' ? '↩' : '✓' ?>
                    </a>
                    <a href="<?= BASE_URL ?>index.php?action=edit&id=<?= $task['id'] ?>" class="btn btn-sm btn-secondary" title="Modifier">✎</a>
                    <a href="<?= BASE_URL ?>index.php?action=delete&id=<?= $task['id'] ?>" class="btn btn-sm btn-danger" title="Supprimer"
                       onclick="return confirm('Supprimer cette tâche ?')">✕</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
