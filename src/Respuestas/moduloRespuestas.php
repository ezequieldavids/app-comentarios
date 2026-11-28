<?php
// Responsabilidad: módulo de respuestas, recibe, valida y vincula. Origen: design.md §3 / RN-003 / reglas 4, 6.

require_once __DIR__ . '/../../config/reglas.php';
require_once __DIR__ . '/../Persistencia/moduloPersistencia.php';

function crearRespuesta(int $comentarioPadre, string $autor, string $contenido): array
{
    $contenidoLimpio = trim($contenido);
    $largo = mb_strlen($contenidoLimpio, 'UTF-8');

    if ($largo < CONTENIDO_MIN) {
        return ['ok' => false, 'mensaje' => MSG_RESPUESTA_CORTA];
    }
    if ($largo > CONTENIDO_MAX) {
        return ['ok' => false, 'mensaje' => MSG_RESPUESTA_LARGA];
    }

    if (existeRespuesta($comentarioPadre)) {
        return ['ok' => false, 'mensaje' => 'No se puede responder a una respuesta'];
    }
    if (!existeComentario($comentarioPadre)) {
        return ['ok' => false, 'mensaje' => 'El comentario al que querés responder no existe'];
    }

    $id = guardarRespuesta($comentarioPadre, $autor, $contenidoLimpio);

    return ['ok' => true, 'id' => $id];
}
