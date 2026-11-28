<?php
// Responsabilidad: módulo de comentarios, recibe y valida. Origen: design.md §3 / D-01 / reglas 1, 6.

require_once __DIR__ . '/../../config/reglas.php';
require_once __DIR__ . '/../Persistencia/moduloPersistencia.php';

function crearComentario(string $autor, string $contenido): array
{
    $contenidoLimpio = trim($contenido);
    $largo = mb_strlen($contenidoLimpio, 'UTF-8');

    if ($largo === 0) {
        return ['ok' => false, 'mensaje' => MSG_COMENTARIO_VACIO];
    }
    if ($largo < CONTENIDO_MIN) {
        return ['ok' => false, 'mensaje' => MSG_COMENTARIO_CORTO];
    }
    if ($largo > CONTENIDO_MAX) {
        return ['ok' => false, 'mensaje' => MSG_COMENTARIO_LARGO];
    }

    $id = guardarComentario($autor, $contenidoLimpio);

    return ['ok' => true, 'id' => $id];
}
