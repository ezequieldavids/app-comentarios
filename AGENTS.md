# AGENTS.md — App de Comentarios

Reglas del proyecto. Cada regla trae su origen entre paréntesis. Si una regla no tiene origen en la spec, no va acá.
Spec que rige: specs/001-publicar-comentarios/requirements.md y specs/001-publicar-comentarios/design.md.

## Propósito

App web de comentarios y respuestas de un nivel sobre artículos. Cliente-servidor simple, sin login. Versión actual: v1.

## Reglas que no se negocian

1. Validá todo el contenido en el backend. El frontend solo repite la misma regla (mismo número, mismo mensaje) para avisar antes de enviar; nunca es la única barrera. (origen: D-01 / RN-001, RN-002)
2. Aceptá solo contenido de 3 a 500 caracteres, extremos incluidos: rechazá 2 y 501, y rechazá vacío o solo espacios. (origen: RN-001, RN-002)
3. Mostrá exactamente los mensajes escritos en el requirements.md (por ejemplo "El comentario no puede superar los 500 caracteres"). Si un mensaje no está escrito, preguntá en vez de inventarlo. (origen: RN-001, RN-002 / F-COM-001 · CA-2, CA-3, CA-4)
4. Mantené Comentario y Respuesta como entidades separadas y rechazá responder a una respuesta: las respuestas tienen un único nivel. (origen: RN-003)
5. No guardes ningún campo de orden en la base: el orden se calcula en cada consulta. Las direcciones del orden y el desempate se definen una sola vez, en src/Consulta/AGENTS.md; no los repitas en otros archivos. (origen: D-02 / RN-004)
6. Respetá los cuatro módulos del diseño y no los mezcles: recibe y valida comentarios, respuestas, persistencia, y consulta y orden. El listado vive en consulta y orden, nunca dentro del módulo que crea comentarios. (origen: D-01, D-02)

## Qué no hacer

7. No agregues login, edición, likes, reacciones, paginación, caché ni rich text. Si el requirements.md no lo pide, no existe en la v1. (origen: D-03 / alcance de la v1 del requirements.md)
8. No simules el rol de moderador con cabeceras, claves ni ningún dato que mande el cliente, y no crees un endpoint de borrado funcional. La regla RN-005 queda declarada y su verificación se difiere. (origen: D-03 / RN-005)
9. No agregues campos que el requirements.md no define. Usá exactamente estos nombres: id, autor, contenido, fechaCreacion y comentarioPadre. (origen: RN-001 / requirements.md sección 3, Entidades)

## Cómo trabajar

10. Si un punto está en las dudas pendientes de design.md sección 5 o no está definido en la spec, preguntá en vez de decidirlo. Mientras no haya respuesta, usá el supuesto provisional de abajo. (origen: design.md sección 5, dudas pendientes)

## Seguridad de la conexión MCP (Semana 7)

11. El servidor MCP de la base se conecta con el usuario `mcp_readonly`, que solo tiene permiso SELECT sobre `app_comentarios`. Nunca uses el usuario `root` ni un usuario con permisos de escritura para que el agente lea el esquema. (origen: lectura Semana 7, sección 9 — permiso mínimo)
12. Las credenciales del servidor MCP viven en `.env` (fuera del repositorio, en `.gitignore`) o en la config no versionada del Host. Nunca las escribas en `.mcp.json`, en el código ni en ningún archivo que se commitee. (origen: lectura Semana 7, sección 9)
13. El agente puede leer el esquema y correr SELECT libremente. Cualquier INSERT, UPDATE o DELETE sobre la base queda deshabilitado en el servidor MCP (modo solo lectura) hasta que una persona lo habilite explícitamente y lo apruebe caso por caso. (origen: lectura Semana 7, sección 9 — aprobación humana para escrituras)

## Supuestos provisionales (decididos en design.md, sección 5)

- El límite de 500 se cuenta por símbolo visible, descartando espacios del principio y del final.
- El doble clic lo previene el cliente; el servidor no deduplica.
- La fecha visible es la hora local del servidor, sin conversión.
