<?php
/**
 * Controller des tâches - CRUD complet
 */

class TaskController
{
    private Task $model;

    public function __construct()
    {
        $this->model = new Task();
    }

    // Liste des tâches
    public function index(): void
    {
        $tasks = $this->model->getAll();
        $dbError = Database::getError();
        $flash = $this->getFlash();

        require __DIR__ . '/../View/tasks/index.php';
    }

    // Formulaire de création
    public function create(): void
    {
        $task = [];
        $errors = [];
        require __DIR__ . '/../View/tasks/form.php';
    }

    // Enregistrer nouvelle tâche
    public function store(): void
    {
        $data = $this->getPostData();
        $errors = $this->validate($data);

        if (empty($errors)) {
            $this->model->create($data);
            $this->setFlash('success', 'Tâche créée avec succès !');
            $this->redirect('index.php');
        }

        $task = $data;
        require __DIR__ . '/../View/tasks/form.php';
    }

    // Formulaire d'édition
    public function edit(?string $id): void
    {
        $task = $this->model->find((int)$id);
        if (!$task) {
            $this->setFlash('error', 'Tâche introuvable');
            $this->redirect('index.php');
        }

        $errors = [];
        require __DIR__ . '/../View/tasks/form.php';
    }

    // Mettre à jour une tâche
    public function update(?string $id): void
    {
        $data = $this->getPostData();
        $errors = $this->validate($data);

        if (empty($errors)) {
            $this->model->update((int)$id, $data);
            $this->setFlash('success', 'Tâche mise à jour !');
            $this->redirect('index.php');
        }

        $task = array_merge(['id' => $id], $data);
        require __DIR__ . '/../View/tasks/form.php';
    }

    // Supprimer une tâche
    public function delete(?string $id): void
    {
        $this->model->delete((int)$id);
        $this->setFlash('success', 'Tâche supprimée !');
        $this->redirect('index.php');
    }

    // Changer le statut
    public function toggle(?string $id): void
    {
        $this->model->toggleStatus((int)$id);
        $this->redirect('index.php');
    }

    // Helpers
    private function getPostData(): array
    {
        return [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'priority' => $_POST['priority'] ?? 'medium',
            'status' => $_POST['status'] ?? 'pending',
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['title'])) {
            $errors['title'] = 'Le titre est obligatoire';
        }
        return $errors;
    }

    private function redirect(string $url): void
    {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = compact('type', 'message');
    }

    private function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
