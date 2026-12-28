<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';

try {
    $buscar = trim((string) ($_GET['buscar'] ?? ''));
    $dia = trim((string) ($_GET['dia'] ?? ''));
    $conCupo = (string) ($_GET['con_cupo'] ?? '');

    $sql = "
        SELECT
            cg.clase_grupal_id,
            cg.nombre,
            cg.dia,
            cg.cupoMaximo,
            cg.inscriptos,
            cg.entrenador_id,
            CONCAT(e.nombre, ' ', e.apellido) AS entrenador_nombre
        FROM clases_grupales cg
        INNER JOIN entrenadores e ON cg.entrenador_id = e.entrenador_id
    ";

    $condiciones = [];
    $parametros = [];

    if ($buscar !== '') {
        $condiciones[] = "cg.nombre LIKE :buscar";
        $parametros[':buscar'] = '%' . $buscar . '%';
    }
    if ($dia !== '') {
        $condiciones[] = "cg.dia = :dia";
        $parametros[':dia'] = $dia;
    }
    if ($conCupo === '1') {
        $condiciones[] = "cg.inscriptos < cg.cupoMaximo";
    }
    if (count($condiciones) > 0) {
        $sql .= " WHERE " . implode(" AND ", $condiciones);
    }

    $sql .= " ORDER BY cg.clase_grupal_id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);

    http_response_code(200);
    echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'errores' => ['Error al obtener el listado de clases grupales.'],
    ], JSON_UNESCAPED_UNICODE);
}
