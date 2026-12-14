<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../clases/ClaseGrupal.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errores' => ['Método no permitido.']], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $datos = $_POST;
    if (empty($datos)) {
        $json = json_decode((string) file_get_contents('php://input'), true);
        if (is_array($json)) {
            $datos = $json;
        }
    }

    $id = filter_var($datos['clase_grupal_id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || (int) $id <= 0) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'errores' => ['El ID de la clase grupal no es válido.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT clase_grupal_id, nombre, dia, cupoMaximo, inscriptos, entrenador_id
        FROM clases_grupales
        WHERE clase_grupal_id = :id
    ");
    $stmt->execute([':id' => (int) $id]);
    $fila = $stmt->fetch();

    if (!$fila) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errores' => ['La clase grupal no existe.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $clase = new ClaseGrupal(
        (int) $fila['clase_grupal_id'],
        (string) $fila['nombre'],
        (string) $fila['dia'],
        (int) $fila['cupoMaximo'],
        (int) $fila['inscriptos'],
        (int) $fila['entrenador_id']
    );

    try {
        $clase->inscribir();
    } catch (Exception $e) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'errores' => [$e->getMessage()]], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmtUpdate = $pdo->prepare("
        UPDATE clases_grupales
        SET inscriptos = :inscriptos
        WHERE clase_grupal_id = :id
    ");
    $stmtUpdate->execute([
        ':inscriptos' => $clase->getInscriptos(),
        ':id' => $clase->getClaseGrupalId(),
    ]);

    http_response_code(200);
    echo json_encode([
        'ok' => true,
        'inscriptos' => $clase->getInscriptos(),
        'cuposDisponibles' => $clase->cuposDisponibles(),
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errores' => ['Error al procesar la inscripción.']], JSON_UNESCAPED_UNICODE);
}
