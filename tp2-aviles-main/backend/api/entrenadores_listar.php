<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';

try {
    $especialidad = trim((string) ($_GET['especialidad'] ?? ''));

    $sql = "
        SELECT
            entrenador_id,
            nombre,
            apellido,
            email,
            especialidad,
            matricula
        FROM entrenadores
    ";

    $parametros = [];
    if ($especialidad !== '') {
        $sql .= " WHERE especialidad = :especialidad";
        $parametros[':especialidad'] = $especialidad;
    }
    $sql .= " ORDER BY entrenador_id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);

    http_response_code(200);
    echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'errores' => ['Error al obtener el listado de entrenadores.'],
    ], JSON_UNESCAPED_UNICODE);
}
