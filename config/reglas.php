<?php
// Responsabilidad: único lugar con los límites y los mensajes. Contendrá el mínimo 3, el máximo 500 y los mensajes literales de requirements.md. Origen: D-01 / reglas 2 y 3 de AGENTS.md.

const CONTENIDO_MIN = 3;
const CONTENIDO_MAX = 500;

const MSG_COMENTARIO_VACIO = 'El comentario no puede estar vacío';
const MSG_COMENTARIO_CORTO = 'El comentario debe tener al menos 3 caracteres';
const MSG_COMENTARIO_LARGO = 'El comentario no puede superar los 500 caracteres';

const MSG_RESPUESTA_LARGA = 'La respuesta no puede superar los 500 caracteres';
const MSG_RESPUESTA_CORTA = 'La respuesta debe tener al menos 3 caracteres';
