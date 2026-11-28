<?php
// Responsabilidad: devolver el listado ordenado con sus respuestas; responder JSON. Origen: F-COM-002 / D-02 / regla 5.

require_once __DIR__ . '/../../src/Consulta/moduloConsultaOrden.php';

header('Content-Type: application/json; charset=utf-8');

echo json_encode(obtenerListado());
