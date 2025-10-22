<?php
namespace App\Model;

/**
 * Modelo Task (comentarios en español).
 */
class Task {
    public ?int $id;
    public string $titulo;
    public ?string $descripcion;
    public string $estado;

    public function __construct(array $data = []) {
        $this->id = $data['id'] ?? null;
        $this->titulo = $data['titulo'] ?? '';
        $this->descripcion = $data['descripcion'] ?? null;
        $this->estado = $data['estado'] ?? 'pendiente';
    }

    public static function validate(array $data): array {
        $errors = [];
        if (trim($data['titulo'] ?? '') === '') $errors['titulo'] = 'El título es obligatorio.';
        if (isset($data['estado']) && !in_array($data['estado'], ['pendiente','completada'])) $errors['estado'] = 'Estado inválido.';
        return $errors;
    }
}
