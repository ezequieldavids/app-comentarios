<?php
// Responsabilidad: módulo de consulta y orden, arma el listado. Origen: design.md §3 / D-02 / RN-004 / reglas 5, 6.

require_once __DIR__ . '/../../config/conexion.php';

function obtenerListado(): array
{
    $pdo = obtenerConexion();

    $comentarios = $pdo->query(
        'SELECT id, autor, contenido, fechaCreacion FROM Comentario ORDER BY fechaCreacion DESC, id DESC'
    )->fetchAll();

    $stmtRespuestas = $pdo->prepare(
        'SELECT id, autor, contenido, fechaCreacion FROM Respuesta WHERE comentarioPadre = :padre ORDER BY fechaCreacion ASC, id ASC'
    );

    foreach ($comentarios as &$comentario) {
        $stmtRespuestas->execute(['padre' => $comentario['id']]);
        $comentario['respuestas'] = $stmtRespuestas->fetchAll();
    }
    unset($comentario);

    return $comentarios;
}
