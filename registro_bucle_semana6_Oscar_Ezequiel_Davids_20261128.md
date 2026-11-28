========================================================================
TRAYECTO ARQUITECTOS DE ORQUESTACIÓN E INGENIERÍA IA
ACTIVIDAD · SEMANA 6 — Registro del Bucle del Agente
========================================================================

> Alumno: Oscar Ezequiel Davids
> Fecha: 2026-11-28 · Herramienta: Otra
> Spec de referencia: specs/001-publicar-comentarios/

------------------------------------------------------------------------
1. CONSIGNA Y CRITERIO DE EVALUACIÓN
------------------------------------------------------------------------

Consigna (la misma del sprint fallido de la Semana 1):
"Agregá la posibilidad de responder a un comentario."

Criterio de evaluación (EARS):
> F-RES-001/CA-1 — CUANDO el usuario responde a un comentario existente, EL SISTEMA DEBERÁ asociar la respuesta al comentario original y mostrarla anidada debajo. Se evalúan también CA-2, CA-3 y CA-4 de la misma feature.

Condición de corte declarada:
> Máximo 3 iteraciones. Si dos intentos consecutivos fallan en el mismo punto exacto, corto y escalo a revisión en vez de seguir ajustando en automático.

------------------------------------------------------------------------
2. REGISTRO DE ITERACIONES
------------------------------------------------------------------------

ITERACIÓN 1
  01. Planificación: Plan: implementar los cuatro módulos del diseño (comentarios, respuestas, persistencia, consulta y orden) más los tres endpoints de public/api/, citando AGENTS.md. Toca: config/reglas.php (regla 2 y 3, límites y mensajes), config/conexion.php (regla 1), src/Persistencia/moduloPersistencia.php (regla 6), src/Comentarios/moduloComentarios.php y src/Respuestas/moduloRespuestas.php (regla 1, 4 y RN-003) y src/Consulta/moduloConsultaOrden.php (regla 5 y 6, AGENTS.md de esa subcarpeta). crearRespuesta valida largo con reglas.php y confirma que el comentarioPadre exista en la tabla Comentario antes de guardar. Herramienta real usada para correr este ciclo: Claude Code (no OpenCode ni Cursor); por eso el campo de arriba dice "Otra".
  02. Acción: Instalé y levanté una base MariaDB real (no hay XAMPP en este entorno, así que armé el equivalente: MariaDB + PHP-PDO) y cargué db/esquema.sql. Implementé los seis archivos del plan. Escribí un test real (tests/test_f_res_001.php) que inserta un comentario, responde, y consulta el listado contra la base de verdad, sin datos inventados. Sin desvíos respecto del plan en esta vuelta.
  03. Evaluación: Corrí tests/test_f_res_001.php contra la base real. CA-1 (la respuesta se guarda y aparece anidada), CA-2 (rechaza >500) y CA-3 (rechaza vacío/corto) pasan. CA-4 no pasa: al responder con comentarioPadre = id de una respuesta ya creada, el sistema la aceptó igual. Causa raíz: Comentario y Respuesta tienen secuencias de id independientes, así que el id de una respuesta puede coincidir numéricamente con el id de un comentario real; el módulo solo preguntaba existeComentario(id) y nunca si ese id pertenecía, en realidad, a una respuesta.
      Resultado: No pasa
  04. Ajuste: Agregar una verificación explícita existeRespuesta(comentarioPadre) antes de aceptar la respuesta, y rechazarla si el id corresponde a una respuesta ya existente, en vez de confiar en que no coincida por casualidad con un id de Comentario.

ITERACIÓN 2
  01. Planificación: Ajustar solo src/Respuestas/moduloRespuestas.php: agregar la llamada a existeRespuesta($comentarioPadre) antes de existeComentario($comentarioPadre), para cubrir RN-003 incluso cuando el id coincide numéricamente con un comentario real. No se toca ningún otro módulo ni el esquema de la base.
  02. Acción: Agregué la verificación existeRespuesta() en crearRespuesta() (la función ya existía en moduloPersistencia.php desde la iteración 1, solo faltaba usarla) y el mensaje 'No se puede responder a una respuesta' cuando corresponde. Sin desvíos.
  03. Evaluación: Volví a correr tests/test_f_res_001.php contra la misma base real: las 11 verificaciones pasan, incluida CA-4. Además probé los tres endpoints por HTTP real, con el servidor embebido de PHP (crear comentario, responder, listar y responder a una respuesta), y el comportamiento coincide con el de los tests.
      Resultado: Pasa
  04. Ajuste: No aplica: la evaluación cerró en objetivo cumplido, sin desvíos pendientes.

------------------------------------------------------------------------
3. CIERRE Y CONTRASTE
------------------------------------------------------------------------

Total de iteraciones hasta aprobar: 2
Cómo cerró el ciclo: Objetivo cumplido: la evaluación pasó

Síntesis final:
> La evaluación fue la fase con más impacto en el resultado: sin un test corrido contra la base real, el bug de CA-4 (los ids de Comentario y Respuesta coinciden numéricamente, por tener secuencias independientes) habría pasado desapercibido. La planificación definió bien los cuatro módulos, pero no alcanzó para prever esa colisión de ids; hizo falta correr el criterio EARS contra datos reales para verla. Frente al sprint de la Semana 1 (un solo intento, sin spec ni evaluación), hoy el ciclo permitió detectar la causa raíz exacta en una vuelta y corregirla en la siguiente, en vez de entregar una respuesta rota sin saberlo.

========================================================================
Generado el 28/11/2026, 11:03:18
