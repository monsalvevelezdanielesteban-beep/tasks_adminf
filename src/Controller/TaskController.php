<?php
namespace App\Controller;

use App\Repository\TaskRepository;
use App\Model\Task;

/**
 * Controlador para manejar peticiones HTTP relacionadas con tareas.
 */
class TaskController {
    private TaskRepository $repo;

    public function __construct(TaskRepository $repo) {
        $this->repo = $repo;
    }

    public function index(): void {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->repo->all());
    }

    public function show(int $id): void {
        $task = $this->repo->find($id);
        if (!$task) { http_response_code(404); echo json_encode(['error'=>'Tarea no encontrada']); return; }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($task);
    }

    public function store(): void {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if (!is_array($data)) { http_response_code(400); echo json_encode(['error'=>'Payload inválido']); return; }
        $errors = Task::validate($data);
        if (!empty($errors)) { http_response_code(422); echo json_encode(['errors'=>$errors]); return; }
        $task = $this->repo->create($data);
        http_response_code(201);
        echo json_encode($task);
    }

    public function update(int $id): void {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if (!is_array($data)) { http_response_code(400); echo json_encode(['error'=>'Payload inválido']); return; }
        $existing = $this->repo->find($id);
        if (!$existing) { http_response_code(404); echo json_encode(['error'=>'Tarea no encontrada']); return; }
        $merged = array_merge($existing, $data);
        $errors = Task::validate($merged);
        if (!empty($errors)) { http_response_code(422); echo json_encode(['errors'=>$errors]); return; }
        $task = $this->repo->update($id, $data);
        echo json_encode($task);
    }

    public function destroy(int $id): void {
        $existing = $this->repo->find($id);
        if (!$existing) { http_response_code(404); echo json_encode(['error'=>'Tarea no encontrada']); return; }
        $ok = $this->repo->delete($id);
        if ($ok) { http_response_code(204); return; }
        http_response_code(500); echo json_encode(['error'=>'No se pudo eliminar']);
    }
}
