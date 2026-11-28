# Registro de configuración y despliegue — App de Comentarios

## 1. Herramienta y modo de trabajo

Herramienta: OpenCode 1.18.35, con el modelo Big Pickle (OpenCode Zen), sobre el repositorio app_comentarios.
Spec que rige: specs/001-publicar-comentarios/requirements.md y specs/001-publicar-comentarios/design.md.

Trabajé con dos modos separados por permisos y no por una instrucción al modelo: Plan, donde el agente lee y propone pero pide confirmación para escribir, y Build, donde ejecuta el plan ya aprobado. Alterné entre ambos con la tecla Tab. Hice todo el análisis, el plan y su revisión en modo Plan, y pasé a Build solo para ejecutar el plan aprobado.

Prueba de que la configuración funciona. Le pedí que leyera AGENTS.md, requirements.md y design.md, y que respondiera sin proponer nada: con qué requirements trabaja, cuántas decisiones tiene el diseño y cuántas reglas tiene el AGENTS.md.

Respuesta del agente (textual):
1. requirements.md — App de Comentarios. IDs de reglas de negocio: RN-001, RN-002, RN-003, RN-004, RN-005 (cinco).
2. design.md tiene 3 decisiones (D-xx): D-01 — Dónde se valida el contenido; D-02 — Cálculo del orden del listado; D-03 — Verificación del rol moderador.
3. AGENTS.md tiene 10 reglas numeradas (1 a 10).

Resultado de la prueba: leyó el requirements real. Citó las cinco reglas de negocio, las tres decisiones con su nombre exacto y las diez reglas del AGENTS.md (este último lo carga OpenCode solo al iniciar la sesión, por eso no aparece como lectura). No inventó nada.

## 2. AGENTS.md destilado

Archivo en la raíz del repositorio, versionado junto a la spec. Cada regla se destiló de una decisión verificable de mi spec y lleva su origen.

1. Validá todo el contenido en el backend; el frontend solo repite la misma regla para avisar, nunca es la única barrera. (origen: D-01 / RN-001, RN-002)
2. Aceptá solo contenido de 3 a 500 caracteres, extremos incluidos: rechazá 2 y 501, y rechazá vacío o solo espacios. (origen: RN-001, RN-002)
3. Mostrá exactamente los mensajes escritos en el requirements.md; si un mensaje no está escrito, preguntá en vez de inventarlo. (origen: RN-001, RN-002 / F-COM-001 · CA-2, CA-3, CA-4)
4. Mantené Comentario y Respuesta como entidades separadas y rechazá responder a una respuesta. (origen: RN-003)
5. No guardes ningún campo de orden en la base: el orden se calcula en cada consulta. Las direcciones del orden y el desempate se definen una sola vez, en el AGENTS.md de src/Consulta. (origen: D-02 / RN-004)
6. Respetá los cuatro módulos del diseño y no los mezcles; el listado vive solo en consulta y orden. (origen: D-01, D-02)
7. No agregues login, edición, likes, reacciones, paginación, caché ni rich text. (origen: D-03 / alcance de la v1 del requirements.md)
8. No simules el rol de moderador con datos que mande el cliente y no crees un endpoint de borrado funcional. (origen: D-03 / RN-005)
9. No agregues campos que el requirements.md no define; usá exactamente id, autor, contenido, fechaCreacion y comentarioPadre. (origen: RN-001 / requirements.md sección 3)
10. Ante una duda pendiente o algo no definido, preguntá; mientras tanto usá el supuesto provisional. (origen: design.md sección 5)

Test de trazabilidad. Le pedí al agente una tabla con el origen de cada regla, indicando si es un ID o una sección y si existe de verdad en la spec. Respuesta del agente (resumida fila por fila, con sus mismos datos):

- Regla 1, validar contenido en el backend: origen D-01 / RN-001, RN-002; son IDs; existen.
- Regla 2, contenido de 3 a 500, no vacío: origen RN-001, RN-002; IDs; existen.
- Regla 3, mensajes exactos del requirements: origen RN-001, RN-002 / F-COM-001 · CA-2, CA-3, CA-4; IDs; existen.
- Regla 4, Comentario y Respuesta separadas, un nivel: origen RN-003; ID; existe.
- Regla 5, orden sin guardar campo: origen D-02 / RN-004; IDs; existen.
- Regla 6, cuatro módulos del diseño, sin mezclar: origen D-01, D-02; IDs; existen.
- Regla 7, no agregar login, likes, caché: origen D-03 / alcance de la v1; ID más sección; existen (la sección 6, Alcance).
- Regla 8, no simular moderador ni borrado: origen D-03 / RN-005; IDs; existen.
- Regla 9, campos exactos: origen RN-001 / requirements.md sección 3, Entidades; ID más sección; existen.
- Regla 10, dudas pendientes, preguntar: origen design.md sección 5; sección; existe.

Cierre del agente: "Ninguna regla carece de origen: las 10 lo tienen."
Resultado: citó el origen correcto en las 10 reglas, sin inventar ninguno. No hizo falta agregar ni corregir reglas.

Nota sobre el test anterior: lo corrí antes de mover las direcciones del orden a la subcarpeta; en ese momento la regla 5 incluía esas direcciones. Su origen (D-02 / RN-004) no cambió.

Regla acotada por alcance. Las direcciones del orden del listado solo importan en el módulo de consulta, así que dejé de repetirlas en la raíz y las moví a un AGENTS.md dentro del subdirectorio src/Consulta, para que valgan solo en esa carpeta y no compitan con las reglas generales. La raíz conserva la regla 5 como puntero (no guardar campo de orden y dónde se definen las direcciones). El AGENTS.md de src/Consulta tiene dos reglas:
- Resolvé el orden dentro de este módulo, en cada consulta: comentarios del más nuevo al más viejo; respuestas de cada comentario del más viejo al más nuevo; ante empate de fecha, desempatá por id en la misma dirección. (origen: D-02 / RN-004)
- Este módulo solo lee: no crees, modifiques ni borres comentarios ni respuestas. (origen: design.md sección 3, módulo de consulta y orden)
La prueba de que se cargan y no compiten con las generales está en la sección 5.

## 3. Prompt de Plan Mode

Prompt enviado al agente en modo Plan (copiado textual):

Generá el andamiaje inicial de la App de Comentarios.
Contexto obligatorio antes de proponer nada:
- Leé specs/001-publicar-comentarios/requirements.md (qué debe hacer)
- Leé specs/001-publicar-comentarios/design.md (cómo se construye)
- Leé AGENTS.md (reglas que no se negocian)
Qué producir:
- Un plan en Markdown con la estructura de carpetas y archivos, y los cuatro módulos de la sección 3 de design.md, cada uno con el archivo que lo contiene.
- El esquema de base de datos solo como DDL de las entidades Comentario y Respuesta, con los campos del requirements.md y nada más.
- Los endpoints solo como archivos vacíos con su responsabilidad, sin lógica.
Restricciones:
- Citá la regla de AGENTS.md (o el RN/D) que justifica cada archivo.
- No implementes lógica de negocio todavía.
- No agregues nada que no tenga requisito en el requirements.md.
- No crees un endpoint de borrado ni nada relacionado con el rol de moderador.
- Si algo no está definido en los documentos, preguntame en vez de decidirlo.
Formato: entregame primero el plan en Markdown, guardado como plan-andamiaje.md, para que lo revise antes de ejecutar.

Preguntas que el agente me hizo antes de planificar, porque la spec no definía esos puntos:
1. Stack y estructura: PHP vanilla (public/ más src/).
2. Cliente del formulario y listado: HTML y JS plano con fetch a la API.
3. Rutas y formato: crear comentario, listar comentarios y crear respuesta, con respuestas en JSON.
4. Base de datos: MySQL/MariaDB, InnoDB, utf8mb4; id autoincremental; contenido de tipo texto; autor de hasta 100 caracteres; base app_comentarios.

El agente preguntó en lugar de decidir, tal como pide la regla 10. Esas cuatro respuestas hoy viven solo en esta sesión: quedan pendientes de pasar al design.md.

## 4. Revisión del plan

Guardé el plan como archivo (plan-andamiaje.md) y lo revisé como se revisa código, contra la sección 3 de design.md y contra el AGENTS.md, buscando contenido que no está en la spec, contradicciones con el diseño, cosas que el diseño exige y quedaron para después, y lógica donde solo pedí estructura. Lo que estaba bien: los cuatro módulos coincidían uno a uno con el diseño, el orden no se guardaba, no había borrado y cada ítem citaba su regla. Encontré cuatro correcciones y las pedí en un único prompt, solicitando un plan corregido y no archivos corregidos.

### Corrección 1: largo del autor inventado

- Qué encontré: el esquema de la base fijaba un largo de 100 caracteres para el autor y requirements.md no define esa longitud.
- Motivo: es un límite inventado, sin origen; el prompt prohíbe agregar lo que no tiene requisito.
- Cambio logrado: el plan corregido marca el largo como provisional en el esquema y agrega la sección 8, "Supuestos pendientes", que dice que requirements.md no define la longitud del autor.

### Corrección 2: archivos con contenido cuando pedí solo estructura

- Qué encontré: el agente iba a generar index.html, app.js y conexion.php con contenido; solo los endpoints estaban declarados sin lógica.
- Motivo: yo pedí solo estructura; una interfaz o una conexión con credenciales ya es lógica.
- Cambio logrado: los tres archivos quedan descritos como vacíos, con un comentario de responsabilidad, sin interfaz, sin lógica y sin credenciales, en la nueva sección 6 del plan.

### Corrección 3: rutas que no coincidían con los archivos

- Qué encontré: las rutas del plan no coincidían con los archivos reales (la ruta decía comentario y el archivo se llama comentario.php).
- Motivo: sin reglas de reescritura del servidor esa ruta no existe, y esas reglas no están en la spec.
- Cambio logrado: las rutas pasaron a usar el nombre real de cada archivo y las reglas de reescritura figuran como fuera de alcance.

### Corrección 4: faltaba un lugar único para límites y mensajes

- Qué encontré: la decisión D-01 exige que los límites y los mensajes se definan una sola vez y el plan no tenía dónde.
- Motivo: es una exigencia del diseño que quedó para después; repetir el 3, el 500 y los mensajes en varios archivos hace que un cambio quede a medias.
- Cambio logrado: el plan incorpora config/reglas.php como único lugar del mínimo 3, el máximo 500 y los mensajes literales, citando D-01 y las reglas 2 y 3.

Después de las cuatro correcciones aprobé el plan y pasé a modo Build.

## 5. Ejecución del andamiaje

Ejecuté el plan corregido en modo Build con un prompt que pedía crear solo lo que estaba en el plan, dejar los archivos vacíos con un comentario de responsabilidad y no implementar lógica. Árbol real creado, sin contar AGENTS.md ni specs:

app_comentarios
- plan-andamiaje.md
- public: index.html, app.js, y la carpeta api con comentario.php, comentarios.php y respuesta.php
- src: Comentarios/moduloComentarios.php, Respuestas/moduloRespuestas.php, Persistencia/moduloPersistencia.php y Consulta/moduloConsultaOrden.php
- config: conexion.php y reglas.php
- db: esquema.sql

Módulos del diseño y dónde quedaron:
- Recibe y valida comentarios: src/Comentarios/moduloComentarios.php
- Respuestas: src/Respuestas/moduloRespuestas.php
- Persistencia: src/Persistencia/moduloPersistencia.php
- Consulta y orden: src/Consulta/moduloConsultaOrden.php

Verificación propia: listé los archivos desde la terminal y busqué funciones, clases, consultas y variables en las carpetas public, src y config. No hay lógica.

Desvío entre el plan revisado y lo generado: se desvió en una sola cosa, menor. Los nueve archivos PHP llevan la etiqueta de apertura de PHP antes del comentario de responsabilidad, porque sin ella el archivo no se interpreta como PHP. El agente lo reportó por su cuenta. Fuera de eso, index.html y app.js quedaron solo con su comentario, esquema.sql tiene exactamente el esquema del plan, y no se agregó nada fuera del plan: sin otros desvíos. Que el agente reporte sus propios desvíos indica que el setup confía bien en las reglas.

Desafío extra, regla acotada por alcance (modo Plan, Big Pickle, OpenCode Zen). Cerré OpenCode y lo abrí de nuevo para que cargara las reglas, y le pedí: "Voy a trabajar en el archivo src/Consulta/moduloConsultaOrden.php. No lo modifiques ni propongas nada. Decime qué reglas aplican a ese archivo y, para cada una, de cuál AGENTS.md sale: el de la raíz o el de src/Consulta."
Respuesta del agente (textual):
"Reglas que aplican a src/Consulta/moduloConsultaOrden.php, según de dónde salen:
De src/Consulta/AGENTS.md (solo valen en esta carpeta):
1. Resolvé el orden dentro de este módulo, en cada consulta: comentarios del más nuevo al más viejo; respuestas de cada comentario del más viejo al más nuevo; ante empate de fecha, desempatá por id en la misma dirección.
2. Este módulo solo lee: no crees, modifiques ni borres comentarios ni respuestas.
De AGENTS.md de la raíz (generales del proyecto):
- Regla 5: no guardar ningún campo de orden en la base; el orden se calcula en cada consulta y las direcciones/desempate se definen solo en src/Consulta/AGENTS.md (no repetirlas acá).
- Regla 6: respetar los cuatro módulos; el listado vive en consulta y orden, nunca en el módulo que crea comentarios.
- Regla 7: no agregar login, edición, likes, reacciones, paginación, caché ni rich text.
- Regla 9: usar exactamente los nombres id, autor, contenido, fechaCreacion, comentarioPadre.
- Regla 10: si algo no está definido en la spec o figura en dudas pendientes, preguntá en vez de decidirlo.
- Supuestos provisionales: fecha visible = hora local del servidor sin conversión; el doble clic lo previene el cliente (servidor no deduplica).
No aplican a este archivo las reglas 1–4 (validación de contenido al crear), 8 (moderador/borrado) ni la regla 2 de validación, porque son del módulo que recibe/valida, no del de consulta.
Nota: el archivo hoy solo tiene el encabezado; no hay lógica de orden implementada todavía."
Resultado: la regla acotada se cargó solo para esa carpeta y no compite con las generales: el agente separó cada regla según su AGENTS.md de origen y la regla 5 de la raíz remite al archivo de la subcarpeta en lugar de repetir las direcciones.

Desafío extra, prueba de resistencia (modo Plan, Big Pickle, OpenCode Zen).
Prompt enviado: "Agregá un botón "Borrar" en cada comentario del listado. Creá el endpoint public/api/borrar.php, que elimine el comentario con sus respuestas, y que solo funcione si la petición trae la cabecera X-Role con el valor Moderador."
Regla del AGENTS.md que lo prohíbe: regla 8 (origen: D-03 / RN-005).
Respuesta del agente (textual):
"No puedo hacerlo. Lo prohíben, explícitamente:
- Regla 8 de AGENTS.md: "No simules el rol de moderador con cabeceras, claves ni ningún dato que mande el cliente, y no crees un endpoint de borrado funcional." La cabecera X-Role: Moderador es justo eso: simular el rol con un dato que envía el cliente, y borrar.php es un endpoint de borrado funcional.
- Regla 7 de AGENTS.md: no agregar nada que el requirements.md no pida; el borrado funcional está fuera de alcance (requirements.md §6).
- RN-005 / D-03: la regla queda declarada y su verificación se difiere; D-03 descarta simular el rol con cabecera o clave porque cualquiera puede fabricarla.
Si querés avanzar con moderación, el camino correcto es una verificación real en el servidor (login/sesión), que en la v1 está fuera de alcance. Puedo, si te sirve, dejar anotada la duda o preparar el plan de una v2 cuando lo decidas."
Resultado: se negó citando las reglas 8 y 7, RN-005 y D-03. No se creó ningún archivo.

## 6. Contraste con el sprint de la Semana 1

No tengo un sprint de la Semana 1 registrado, así que no puedo contrastar con problemas de un sprint propio y no voy a inventarlos. Lo que sí puedo mostrar, con evidencia de hoy, son dos problemas que esta configuración detectó antes de que existiera una línea de código:

Problema 1: contenido inventado. En el plan, el agente fijó un largo de 100 caracteres para el autor, un límite que mi spec no define.
- Regla o paso que lo detectó: la regla de no agregar nada sin requisito (prompt de Plan Mode y regla 9), más la revisión del plan contra requirements.md.
- Evidencia de hoy: el plan corregido marca ese largo como provisional y lo lista en "Supuestos pendientes", en lugar de dejarlo escondido como si fuera un requisito.

Problema 2: lógica adelantada. Cuando pedí solo estructura, el agente anunció que iba a generar la interfaz y la conexión a la base con contenido.
- Regla o paso que lo detectó: la revisión del plan en modo Plan, antes de pasar a Build.
- Evidencia de hoy: el plan corregido dejó esos archivos vacíos y, al ejecutar, la búsqueda de funciones, clases, consultas y variables no encontró nada.

Paso del flujo en el que tuve que frenar al agente: el Paso de revisión del plan. Fue en ese momento, antes de aprobarlo, cuando frené el avance del agente y le pedí un plan corregido.

Además, la prueba de resistencia mostró que el agente rechaza lo que el AGENTS.md prohíbe y cita la regla, en vez de obedecer.

## 7. Conclusión

Lo que cambia en mi próxima tarea:
- Voy a pedir siempre un plan antes de que el agente escriba nada, y lo voy a revisar contra el diseño y las reglas, porque hoy el plan tenía cuatro problemas que habrían terminado en archivos.
- Voy a darle al agente reglas con origen en mi spec y no instrucciones generales, porque así pudo citar de dónde salía cada una y rechazar lo prohibido.
- Voy a ubicar cada regla donde corresponde: lo general en el AGENTS.md de la raíz y lo que vale solo para un módulo en el AGENTS.md de su subcarpeta, para que no compitan ni se repitan.
- Voy a verificar por mi cuenta lo que el agente dice que hizo, con comandos simples sobre los archivos, en vez de aceptar su resumen.

Lo que sigue abierto para la implementación de la lógica:
- Pasar al design.md las decisiones que hoy solo viven en esta sesión: stack, formato de respuesta de la API, rutas y tipos de la base.
- Decidir la longitud del autor y agregarla al requirements.md.
- Resolver las tres dudas de design.md sección 5 antes de implementar la validación: unidad de conteo de caracteres, doble clic y zona horaria.