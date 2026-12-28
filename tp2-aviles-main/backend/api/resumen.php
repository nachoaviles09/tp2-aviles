<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';

try {
    $sql = "
        SELECT
            COUNT(*) AS total,
            COALESCE(SUM(inscriptos), 0) AS inscriptosTotales,
            COALESCE(SUM(cupoMaximo), 0) AS cuposTotales
        FROM clases_grupales
    ";

    $fila = $pdo->query($sql)->fetch();

    http_response_code(200);
    echo json_encode([
        'total' => (int) ($fila['total'] ?? 0),
        'inscriptosTotales' => (int) ($fila['inscriptosTotales'] ?? 0),
        'cuposTotales' => (int) ($fila['cuposTotales'] ?? 0),
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'errores' => ['Error al calcular el resumen de clases grupales.'],
    ], JSON_UNESCAPED_UNICODE);
}
