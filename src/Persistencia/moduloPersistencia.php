<?php
// Responsabilidad: módulo de persistencia, guarda Comentario y Respuesta. Origen: design.md §3 / D-01 / regla 6.

require_once __DIR__ . '/../../config/conexion.php';

function guardarComentario(string $autor, string $contenido): int
{
    $pdo = obtenerConexion();
    $stmt = $pdo->prepare(
        'INSERT INTO Comentario (autor, contenido, fechaCreacion) VALUES (:autor, :contenido, NOW())'
    );
    $stmt->execute(['autor' => $autor, 'contenido' => $contenido]);

    return (int) $pdo->lastInsertId();
}

function guardarRespuesta(int $comentarioPadre, string $autor, string $contenido): int
{
    $pdo = obtenerConexion();
    $stmt = $pdo->prepare(
        'INSERT INTO Respuesta (comentarioPadre, autor, contenido, fechaCreacion) VALUES (:padre, :autor, :contenido, NOW())'
    );
    $stmt->execute(['padre' => $comentarioPadre, 'autor' => $autor, 'contenido' => $contenido]);

    return (int) $pdo->lastInsertId();
}

function existeComentario(int $id): bool
{
    $pdo = obtenerConexion();
    $stmt = $pdo->prepare('SELECT 1 FROM Comentario WHERE id = :id');
    $stmt->execute(['id' => $id]);

    return (bool) $stmt->fetchColumn();
}

function existeRespuesta(int $id): bool
{
    $pdo = obtenerConexion();
    $stmt = $pdo->prepare('SELECT 1 FROM Respuesta WHERE id = :id');
    $stmt->execute(['id' => $id]);

    return (bool) $stmt->fetchColumn();
}
