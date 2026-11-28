# design.md — App de Comentarios

Versión: 1.1
Autor: Oscar Davids
Fecha: 2026-10-09
Referencia: specs/001-publicar-comentarios/requirements.md

## 1. Arquitectura general

Arquitectura cliente-servidor simple: el cliente envía los datos del formulario a una API que valida el contenido y lo persiste en una base de datos relacional con dos entidades separadas (Comentario y Respuesta); esa misma API expone una consulta de lectura que arma el listado ordenado de comentarios con sus respuestas. No hay estado de sesión ni autenticación: cada petición se identifica únicamente por los datos del formulario, tal como define el requirements.md.

## 2. Decisiones técnicas (ADR)

### D-01 — Dónde se valida el contenido

- Contexto: RN-001 exige entre 3 y 500 caracteres y RN-002 prohíbe guardar contenido vacío o solo espacios. Los casos borde son el límite superior y el inferior: 500 caracteres se aceptan y 501 se rechazan; 3 se aceptan y 2 se rechazan, tanto para comentarios como para respuestas.
- Decisión: el servidor es la autoridad final de validación; el cliente repite la misma regla (mismo número, mismo mensaje) solo para avisar antes de enviar.
- Alternativas consideradas: (a) validar solo en el cliente, se descartó porque un envío directo a la API saltea el formulario y permitiría guardar 501 caracteres o un texto vacío; (b) validar solo en el servidor sin aviso previo, se descartó porque el lector recién se enteraría del error después de enviar y perdería lo escrito si el formulario se recarga.
- Justificación: el servidor es la única capa que el cliente no puede evitar, así que es la que garantiza RN-001 y RN-002 en todos los casos. El cliente mejora la experiencia pero no reemplaza la regla; los límites se definen una sola vez y el cliente los replica.
- Requisito relacionado: F-COM-001 · CA-2

### D-02 — Cálculo del orden del listado

- Contexto: RN-004 fija dos direcciones distintas: los comentarios van del más nuevo al más viejo y las respuestas de cada comentario del más viejo al más nuevo (orden de conversación). El caso borde es el empate: dos registros creados en el mismo segundo.
- Decisión: el orden se calcula en cada consulta, nunca se guarda precalculado. Comentarios: fecha de creación descendente; respuestas: fecha de creación ascendente. Ante empate de fecha, se desempata por id en la misma dirección que el criterio principal.
- Alternativas consideradas: (a) guardar un campo de orden precalculado, se descartó porque hay que mantenerlo sincronizado en cada alta y a este volumen no aporta nada; (b) ordenar solo por fecha sin desempate, se descartó porque dos registros con la misma fecha podrían aparecer en distinto orden entre una consulta y otra.
- Justificación: calcular el orden en la consulta es más simple de mantener y alcanza para el volumen esperado; el desempate por id vuelve el resultado determinista en el único caso borde real.
- Requisito relacionado: F-COM-002 · CA-1

### D-03 — Verificación del rol moderador

- Contexto: RN-005 y F-MOD-001 exigen que solo un moderador borre un comentario o respuesta, pero el requirements.md deja la autenticación fuera de alcance en la v1: no hay login, sesión ni cuentas.
- Decisión: el rol de moderador queda declarado en la spec (RN-005) y su verificación se difiere a una versión posterior; en la v1 no se simula el rol con cabeceras ni claves enviadas por el cliente y no se construye un borrado funcional.
- Alternativas consideradas: (a) construir login en la v1 para validar el rol, se descartó porque el requirements.md declara la autenticación fuera de alcance; (b) simular el rol con un dato que envía el cliente (cabecera o clave), se descartó porque cualquiera que llame directo a la API puede fabricarlo, así que sería apariencia de control y no control.
- Justificación: declarar la regla sin simular su cumplimiento documenta la intención de negocio sin dar una falsa sensación de seguridad; cuando exista una verificación real en el servidor, solo hay que conectarla a una regla ya escrita.
- Requisito relacionado: F-MOD-001 · CA-2

## 3. Estructura de módulos

- Módulo de comentarios (recibe y valida): toma autor y contenido del formulario y aplica RN-001 y RN-002 antes de pasar el dato a persistencia. Se explica por D-01.
- Módulo de respuestas (recibe, valida y vincula): recibe una respuesta, aplica las mismas reglas de contenido, comprueba que el comentario padre exista y rechaza responder a otra respuesta (RN-003). Se explica por D-01.
- Módulo de persistencia (guarda): almacena Comentario y Respuesta con su fecha de creación; el alta es atómica, se guarda completa o no se guarda. Se explica por D-01.
- Módulo de consulta y orden (lista): arma el listado aplicando RN-004 en el momento de responder: comentarios descendentes, respuestas ascendentes, desempate por id. Se explica por D-02.

## 4. Fuera de alcance técnico

- Cachear el listado de comentarios: se descartó porque habría que invalidar el caché en cada alta, y a esta escala las altas son más frecuentes que las lecturas repetidas.
- Construir autenticación en la v1: se descartó porque el requirements.md la declara fuera de alcance (ver D-03).
- Precalcular y persistir el orden del listado: se descartó en D-02 por el costo de mantenimiento sin necesidad real.

## 5. Dudas técnicas pendientes

- Unidad de conteo de los límites de 3 y 500 caracteres. Si cuenta por símbolo visible, un emoji compuesto cuenta 1; si cuenta por bytes o unidades internas, puede contar varios y rechazar un texto que el lector ve corto. Mientras tanto se asume conteo por símbolo visible, descartando los espacios del principio y del final. Lo decide el autor del proyecto antes de implementar la validación.
- Doble clic en "enviar". Si no se previene, se guardan dos registros idénticos; si se previene, hay que definir cuánto tiempo cuenta como duplicado. Mientras tanto se asume que el cliente deshabilita el botón tras el primer envío y el servidor no deduplica. Lo decide el autor del proyecto.
- Zona horaria de la fecha visible. Cambia el texto mostrado en F-COM-002, no el orden. Mientras tanto se asume la hora local del servidor, mostrada sin conversión. Lo decide el autor del proyecto.
