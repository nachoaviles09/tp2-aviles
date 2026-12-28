<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';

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

    $stmt = $pdo->prepare("DELETE FROM clases_grupales WHERE clase_grupal_id = :id");
    $stmt->execute([':id' => (int) $id]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errores' => ['La clase grupal no existe.']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(200);
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errores' => ['Error al eliminar la clase grupal.']], JSON_UNESCAPED_UNICODE);
}
