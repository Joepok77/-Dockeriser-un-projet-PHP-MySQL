<?php
/**
 * Model Task - Gestion des tâches en BDD
 */

class Task
{
    private ?PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function isConnected(): bool
    {
        return $this->db !== null;
    }

    public function getAll(): array
    {
        if (!$this->db) return [];

        $stmt = $this->db->query(
            "SELECT * FROM tasks ORDER BY
             CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END,
             created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        if (!$this->db) return null;

        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        if (!$this->db) return false;

        $stmt = $this->db->prepare(
            "INSERT INTO tasks (title, description, priority, status) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['priority'] ?? 'medium',
            $data['status'] ?? 'pending'
        ]);
    }

    public function update(int $id, array $data): bool
    {
        if (!$this->db) return false;

        $stmt = $this->db->prepare(
            "UPDATE tasks SET title = ?, description = ?, priority = ?, status = ? WHERE id = ?"
        );
        return $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['priority'] ?? 'medium',
            $data['status'] ?? 'pending',
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        if (!$this->db) return false;

        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toggleStatus(int $id): bool
    {
        if (!$this->db) return false;

        $stmt = $this->db->prepare(
            "UPDATE tasks SET status = CASE WHEN status = 'completed' THEN 'pending' ELSE 'completed' END WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    public static function getStatuses(): array
    {
        return [
            'pending' => 'En attente',
            'in_progress' => 'En cours',
            'completed' => 'Terminée'
        ];
    }

    public static function getPriorities(): array
    {
        return [
            'low' => 'Basse',
            'medium' => 'Moyenne',
            'high' => 'Haute'
        ];
    }
}
