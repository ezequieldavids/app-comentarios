<?php
// Test real de F-RES-001 contra la base MariaDB local. No simula datos: inserta y consulta de verdad.

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../src/Comentarios/moduloComentarios.php';
require_once __DIR__ . '/../src/Respuestas/moduloRespuestas.php';
require_once __DIR__ . '/../src/Consulta/moduloConsultaOrden.php';

$pdo = obtenerConexion();
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
$pdo->exec('TRUNCATE TABLE Respuesta');
$pdo->exec('TRUNCATE TABLE Comentario');
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');

$fallos = 0;

function verificar(string $nombre, bool $condicion, &$fallos): void
{
    echo ($condicion ? "PASA" : "NO PASA") . " — $nombre\n";
    if (!$condicion) {
        $fallos++;
    }
}

// --- Setup: dos comentarios padre reales ---
$c1 = crearComentario('Ana', 'Primer comentario de prueba');
$c2 = crearComentario('Beto', 'Segundo comentario de prueba');
verificar('setup: comentario 1 creado', $c1['ok'], $fallos);
verificar('setup: comentario 2 creado', $c2['ok'], $fallos);
$idComentario1 = $c1['id'];
$idComentario2 = $c2['id'];

// --- CA-1: respuesta válida se guarda y se muestra anidada bajo su comentario padre ---
$r1 = crearRespuesta($idComentario2, 'Carla', 'Esta es una respuesta válida');
verificar('CA-1: la respuesta se guarda (ok=true)', $r1['ok'], $fallos);

$listado = obtenerListado();
$comentario2 = null;
foreach ($listado as $c) {
    if ($c['id'] === $idComentario2) {
        $comentario2 = $c;
    }
}
$anidada = false;
if ($comentario2 !== null) {
    foreach ($comentario2['respuestas'] as $resp) {
        if ($resp['contenido'] === 'Esta es una respuesta válida' && $resp['autor'] === 'Carla') {
            $anidada = true;
        }
    }
}
verificar('CA-1: la respuesta aparece anidada bajo el comentario padre en el listado', $anidada, $fallos);

// --- CA-2: respuesta de más de 500 caracteres se rechaza ---
$textoLargo = str_repeat('a', 501);
$r2 = crearRespuesta($idComentario1, 'Dana', $textoLargo);
verificar('CA-2: respuesta de 501 caracteres rechazada', $r2['ok'] === false, $fallos);
verificar('CA-2: mensaje exacto del requirements.md', ($r2['mensaje'] ?? '') === 'La respuesta no puede superar los 500 caracteres', $fallos);

// --- CA-3: respuesta vacía, solo espacios o < 3 caracteres se rechaza ---
$r3a = crearRespuesta($idComentario1, 'Elio', '');
$r3b = crearRespuesta($idComentario1, 'Elio', '   ');
$r3c = crearRespuesta($idComentario1, 'Elio', 'ok');
verificar('CA-3: respuesta vacía rechazada', $r3a['ok'] === false, $fallos);
verificar('CA-3: respuesta de solo espacios rechazada', $r3b['ok'] === false, $fallos);
verificar('CA-3: respuesta de 2 caracteres rechazada', $r3c['ok'] === false, $fallos);
verificar('CA-3: mensaje exacto del requirements.md', ($r3c['mensaje'] ?? '') === 'La respuesta debe tener al menos 3 caracteres', $fallos);

// --- CA-4: no se puede responder a una respuesta (RN-003) ---
// idRespuesta1 es el id de la respuesta ya creada en CA-1 dentro de la tabla Respuesta.
$idRespuesta1 = $r1['id'];
$r4 = crearRespuesta($idRespuesta1, 'Fede', 'Intento responder a una respuesta');
verificar('CA-4: no se permite responder a una respuesta (RN-003)', $r4['ok'] === false, $fallos);

echo "\n" . ($fallos === 0 ? "TODOS LOS CRITERIOS PASAN" : "$fallos CRITERIO(S) NO PASAN") . "\n";
exit($fallos === 0 ? 0 : 1);
