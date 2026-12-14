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

    $cupoMaximo = filter_var($datos['cupoMaximo'] ?? null, FILTER_VALIDATE_INT);
    $inscriptos = filter_var($datos['inscriptos'] ?? 0, FILTER_VALIDATE_INT);
    $entrenadorId = filter_var($datos['entrenador_id'] ?? null, FILTER_VALIDATE_INT);

    if ($cupoMaximo === false || $inscriptos === false || $entrenadorId === false) {
        throw new Exception("Los campos numéricos (cupo máximo, inscriptos y entrenador) deben ser enteros válidos.");
    }

    $clase = new ClaseGrupal(
        1,
        (string) ($datos['nombre'] ?? ''),
        (string) ($datos['dia'] ?? ''),
        (int) $cupoMaximo,
        (int) $inscriptos,
        (int) $entrenadorId
    );

    $sql = "
        INSERT INTO clases_grupales (nombre, dia, cupoMaximo, inscriptos, entrenador_id)
        VALUES (:nombre, :dia, :cupoMaximo, :inscriptos, :entrenador_id)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $clase->getNombre(),
        ':dia' => $clase->getDia(),
        ':cupoMaximo' => $clase->getCupoMaximo(),
        ':inscriptos' => $clase->getInscriptos(),
        ':entrenador_id' => $clase->getEntrenadorId(),
    ]);

    http_response_code(201);
    echo json_encode(['ok' => true, 'clase_grupal_id' => (int) $pdo->lastInsertId()], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'errores' => ['El entrenador seleccionado no existe.']], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errores' => ['Error al guardar la clase grupal en la base de datos.']], JSON_UNESCAPED_UNICODE);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errores' => [$e->getMessage()]], JSON_UNESCAPED_UNICODE);
}
