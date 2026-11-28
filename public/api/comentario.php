<?php
// Responsabilidad: recibir y validar un comentario nuevo; responder JSON. Origen: F-COM-001 / D-01 / regla 1.

require_once __DIR__ . '/../../src/Comentarios/moduloComentarios.php';

header('Content-Type: application/json; charset=utf-8');

$datos = json_decode(file_get_contents('php://input'), true);
if (!is_array($datos)) {
    $datos = $_POST;
}

$autor = trim((string) ($datos['autor'] ?? ''));
$contenido = (string) ($datos['contenido'] ?? '');

$resultado = crearComentario($autor, $contenido);

if (!$resultado['ok']) {
    http_response_code(400);
}

echo json_encode($resultado);
