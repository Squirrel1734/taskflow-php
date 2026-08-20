<?php

declare(strict_types=1);

final class TaskRepository
{
    private const ALLOWED_PRIORITIES = ['low', 'medium', 'high'];

    public function __construct(private PDO $pdo)
    {
    }

    public function all(array $filters = []): array
    {
        $conditions = [];
        $params = [];

        $search = trim((string)($filters['search'] ?? ''));
        if ($search !== '') {
            $conditions[] = '(title LIKE :search OR description LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $status = (string)($filters['status'] ?? 'all');
        if ($status === 'open') {
            $conditions[] = 'is_completed = 0';
        } elseif ($status === 'completed') {
            $conditions[] = 'is_completed = 1';
        }

        $priority = (string)($filters['priority'] ?? 'all');
        if (in_array($priority, self::ALLOWED_PRIORITIES, true)) {
            $conditions[] = 'priority = :priority';
            $params['priority'] = $priority;
        }

        $sql = 'SELECT * FROM tasks';

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY is_completed ASC, 
                 CASE priority WHEN "high" THEN 1 WHEN "medium" THEN 2 ELSE 3 END,
                 due_date IS NULL ASC,
                 due_date ASC,
                 id DESC';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO tasks (title, description, priority, due_date)
             VALUES (:title, :description, :priority, :due_date)'
        );

        $statement->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'due_date' => $data['due_date'] !== '' ? $data['due_date'] : null,
        ]);
    }

    public function toggle(int $id): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE tasks
             SET is_completed = CASE WHEN is_completed = 1 THEN 0 ELSE 1 END,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );

        $statement->execute(['id' => $id]);
    }

    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    public function stats(): array
    {
        $statement = $this->pdo->query(
            'SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN is_completed = 0 THEN 1 ELSE 0 END) AS open,
                SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) AS completed
             FROM tasks'
        );

        $stats = $statement->fetch();

        return [
            'total' => (int)($stats['total'] ?? 0),
            'open' => (int)($stats['open'] ?? 0),
            'completed' => (int)($stats['completed'] ?? 0),
        ];
    }
}
