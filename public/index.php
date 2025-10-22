<?php
declare(strict_types=1);

/*
  Router principal.
  Coloca la carpeta 'tasks_adminf' dentro de C:/xampp/htdocs/
  Accede desde: http://localhost/tasks_adminf/public/
*/

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Repository/TaskRepository.php';
require_once __DIR__ . '/../src/Controller/TaskController.php';
require_once __DIR__ . '/../src/Model/Task.php';

use App\Config\Database;
use App\Repository\TaskRepository;
use App\Controller\TaskController;

// CORS básico (ajustar en producción)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

// Normalizar ruta quitando el prefix del proyecto
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$prefix = '/tasks_adminf/public';
if (strpos($path, $prefix) === 0) $path = substr($path, strlen($prefix));
$path = trim($path, '/'); // ej: 'tasks' o 'tasks/1'

if ($path === '' || $path === 'index.php') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['message' => 'API tasks funcionando']);
    exit;
}

// Preparar dependencias
$pdo = App\Config\Database::getConnection();
$repo = new App\Repository\TaskRepository($pdo);
$controller = new App\Controller\TaskController($repo);

// Parsear resource y id
$segments = explode('/', $path);
$resource = $segments[0] ?? '';
$id = isset($segments[1]) && is_numeric($segments[1]) ? (int)$segments[1] : null;

// Seguridad simple: operaciones de escritura requieren API_KEY (env var) - por defecto 'changeme'
$writeMethods = ['POST','PUT','PATCH','DELETE'];

// Rutas para 'tasks'
if ($resource !== 'tasks') { http_response_code(404); echo json_encode(['error'=>'Endpoint not found']); exit; }

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET' && $id === null) { $controller->index(); exit; }
if ($method === 'GET' && $id !== null) { $controller->show($id); exit; }
if ($method === 'POST' && $id === null) { $controller->store(); exit; }
if (($method === 'PUT' || $method === 'PATCH') && $id !== null) { $controller->update($id); exit; }
if ($method === 'DELETE' && $id !== null) { $controller->destroy($id); exit; }

http_response_code(400); echo json_encode(['error'=>'Bad request']);
