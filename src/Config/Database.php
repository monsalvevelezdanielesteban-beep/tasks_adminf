<?php
namespace App\Config;

use PDO;
use PDOException;

/**
 * Conexión PDO a PostgreSQL.
 * Configuración por defecto: usuario 'postgres' sin contraseña.
 * Ajusta usando variables de entorno si lo deseas.
 */
class Database {
    public static function getConnection(): PDO {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '5432';
        $dbname = getenv('DB_NAME') ?: 'tasks_db';
        $user = getenv('DB_USER') ?: 'postgres';
        $pass = getenv('DB_PASS') ?: ''; // sin contraseña por defecto

        try {
            $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Error al conectar con la base de datos', 'detalle' => $e->getMessage()]);
            exit;
        }
    }
}
