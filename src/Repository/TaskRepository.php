<?php
namespace App\Repository;

use PDO;
use App\Model\Task;

/**
 * Repositorio (DAO) para tareas.
 */
class TaskRepository {
    private PDO $pdo;
    private string $table = 'tasks';

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function all(): array {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): array {
        $stmt = $this->pdo->prepare("INSERT INTO {$this->table} (titulo, descripcion, estado) VALUES (:titulo, :descripcion, :estado) RETURNING *");
        $stmt->execute([
            'titulo' => $data['titulo'],
            'descripcion' => $data['descripcion'] ?? null,
            'estado' => $data['estado'] ?? 'pendiente'
        ]);
        return $stmt->fetch();
    }

    public function update(int $id, array $data): ?array {
        $fields = [];
        $params = ['id' => $id];
        if (isset($data['titulo'])) { $fields[] = 'titulo = :titulo'; $params['titulo'] = $data['titulo']; }
        if (array_key_exists('descripcion', $data)) { $fields[] = 'descripcion = :descripcion'; $params['descripcion'] = $data['descripcion']; }
        if (isset($data['estado'])) { $fields[] = 'estado = :estado'; $params['estado'] = $data['estado']; }
        if (empty($fields)) return $this->find($id);
        $fields[] = 'updated_at = now()';
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id RETURNING *";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
