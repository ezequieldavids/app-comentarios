---
name: validacion-contenido-comentarios
description: Verifica que el código que crea o guarda un comentario o respuesta cumpla la regla de contenido de 3 a 500 caracteres y use exactamente los mensajes del requirements.md. Usar al escribir o modificar validaciones de contenido en los módulos de comentarios o respuestas.
---

# Instrucciones

1. Releer RN-001, RN-002 y la decisión D-01 del design.md antes de tocar la validación.
2. Confirmar que el rechazo ocurre en el backend: el frontend puede repetir la regla para avisar antes de enviar, pero nunca es la única barrera.
3. Verificar los límites exactos: aceptar 3 y 500 caracteres, rechazar 2 y 501, y rechazar contenido vacío o solo espacios (conteo por símbolo visible, según design.md sección 5).
4. Usar los mensajes tal cual están en el requirements.md ("El comentario no puede superar los 500 caracteres", "El comentario no puede estar vacío", "El comentario debe tener al menos 3 caracteres"), sin reescribirlos.
5. Si el texto es de una respuesta, aplicar el mismo límite y los mensajes equivalentes para respuesta.
6. Si aparece un campo o una regla que no está en el requirements.md, señalarlo como duda pendiente en vez de inventarlo.

## Cuándo NO aplicar

No aplica al módulo de consulta y orden (src/Consulta), que no valida contenido. Tampoco aplica a tareas de acceso a la base vía MCP ni a cambios de estilo o maquetado que no toquen la validación.
