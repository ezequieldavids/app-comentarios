<?php
// Responsabilidad: recibir, validar y vincular una respuesta a un comentario; responder JSON. Origen: F-RES-001 / RN-003 / regla 4.

require_once __DIR__ . '/../../src/Respuestas/moduloRespuestas.php';

header('Content-Type: application/json; charset=utf-8');

$datos = json_decode(file_get_contents('php://input'), true);
if (!is_array($datos)) {
    $datos = $_POST;
}

$comentarioPadre = (int) ($datos['comentarioPadre'] ?? 0);
$autor = trim((string) ($datos['autor'] ?? ''));
$contenido = (string) ($datos['contenido'] ?? '');

$resultado = crearRespuesta($comentarioPadre, $autor, $contenido);

if (!$resultado['ok']) {
    http_response_code(400);
}

echo json_encode($resultado);
