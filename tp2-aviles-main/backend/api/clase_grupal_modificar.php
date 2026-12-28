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
    $cupoMaximo = filter_var($datos['cupoMaximo'] ?? null, FILTER_VALIDATE_INT);
    $inscriptos = filter_var($datos['inscriptos'] ?? null, FILTER_VALIDATE_INT);
    $entrenadorId = filter_var($datos['entrenador_id'] ?? null, FILTER_VALIDATE_INT);

    if ($id === false || $cupoMaximo === false || $inscriptos === false || $entrenadorId === false) {
        throw new Exception("Todos los campos numéricos deben ser enteros válidos.");
    }

    $clase = new ClaseGrupal(
        (int) $id,
        (string) ($datos['nombre'] ?? ''),
        (string) ($datos['dia'] ?? ''),
        (int) $cupoMaximo,
        (int) $inscriptos,
        (int) $entrenadorId
    );

    $stmtExiste = $pdo->prepare("SELECT clase_grupal_id FROM clases_grupales WHERE clase_grupal_id = :id");
    $stmtExiste->execute([':id' => $clase->getClaseGrupalId()]);
    if (!$stmtExiste->fetch()) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errores' => ['La clase grupal no existe.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $sql = "
        UPDATE clases_grupales
        SET nombre = :nombre, dia = :dia, cupoMaximo = :cupoMaximo,
            inscriptos = :inscriptos, entrenador_id = :entrenador_id
        WHERE clase_grupal_id = :id
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $clase->getNombre(),
        ':dia' => $clase->getDia(),
        ':cupoMaximo' => $clase->getCupoMaximo(),
        ':inscriptos' => $clase->getInscriptos(),
        ':entrenador_id' => $clase->getEntrenadorId(),
        ':id' => $clase->getClaseGrupalId(),
    ]);

    http_response_code(200);
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'errores' => ['El entrenador seleccionado no existe.']], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errores' => ['Error al modificar la clase grupal.']], JSON_UNESCAPED_UNICODE);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errores' => [$e->getMessage()]], JSON_UNESCAPED_UNICODE);
}
