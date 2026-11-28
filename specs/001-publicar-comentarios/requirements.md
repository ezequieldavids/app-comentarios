# requirements.md — App de Comentarios

Versión: 1.0
Autor: Oscar Davids

## 1. Contexto y objetivos

App web para publicar comentarios de lectores sobre artículos. Funciona sobre PHP y MySQL locales (XAMPP). No requiere login: el autor se identifica solo con el nombre que escribe en el formulario.

## 2. Glosario

- Comentario: aporte publicado por un lector sobre un artículo.
- Respuesta: aporte publicado y vinculado a un comentario padre.
- Autor: persona que escribe un comentario o respuesta (no es una cuenta de usuario).
- Moderador: persona autorizada a borrar comentarios y respuestas. En la v1 el rol está declarado pero no se verifica.

## 3. Entidades del dominio

### Comentario
- id
- autor (nombre visible, no es un usuario del sistema)
- contenido (texto, 3 a 500 caracteres)
- fechaCreacion (fecha y hora)

### Respuesta
- id
- comentarioPadre (id del comentario al que responde)
- autor
- contenido (texto, 3 a 500 caracteres)
- fechaCreacion

Relaciones: un Comentario puede tener muchas Respuestas. Una Respuesta pertenece a exactamente un Comentario.

## 4. Reglas de negocio

- RN-001 El contenido de un comentario o respuesta debe tener entre 3 y 500 caracteres, ambos extremos incluidos.
- RN-002 Un comentario o respuesta vacío o compuesto solo por espacios nunca puede guardarse.
- RN-003 Las respuestas tienen un único nivel de profundidad: no se puede responder a una respuesta.
- RN-004 Los comentarios se ordenan por fecha de creación, del más nuevo al más viejo; las respuestas de cada comentario, del más viejo al más nuevo (orden de conversación). Si dos registros comparten fecha, se desempata por id en la misma dirección.
- RN-005 Solo un moderador puede borrar un comentario o una respuesta.

## 5. Features

### F-COM-001: Crear un comentario

Como lector, quiero escribir un comentario en un artículo, para compartir mi opinión.

Criterios de aceptación
- CA-1. Dado que el campo está visible y el texto tiene de 3 a 500 caracteres, cuando envío el formulario, entonces el comentario se guarda y se muestra en el listado con autor y fecha.
- CA-2. Dado que el texto supera los 500 caracteres, cuando envío, entonces no se guarda nada y se muestra el mensaje "El comentario no puede superar los 500 caracteres".
- CA-3. Dado que el texto está vacío o es solo espacios, cuando envío, entonces no se guarda nada y se muestra el mensaje "El comentario no puede estar vacío".
- CA-4. Dado que el texto tiene 1 o 2 caracteres, cuando envío, entonces no se guarda nada y se muestra el mensaje "El comentario debe tener al menos 3 caracteres".

Fuera de alcance de esta feature: editar o borrar un comentario ya publicado.

### F-COM-002: Listar comentarios

Como lector, quiero ver los comentarios de los artículos, para enterarme de la conversación.

Criterios de aceptación
- CA-1. Dado que existen comentarios, cuando abro el artículo, entonces se muestran ordenados de más nuevo a más viejo (RN-004).
- CA-2. Dado que no existen comentarios, cuando abro el artículo, entonces se muestra el mensaje "Aún no hay comentarios".
- CA-3. Dado que un comentario tiene respuestas, cuando se lo muestra, entonces sus respuestas aparecen debajo, ordenadas de más vieja a más nueva (RN-004).

Fuera de alcance de esta feature: paginación ("ver más") y filtros de listado.

### F-RES-001: Responder a un comentario

Como lector, quiero responder a un comentario existente, para aportar sobre lo que dijo otra persona.

Criterios de aceptación
- CA-1. Dado que existe un comentario padre, cuando envío una respuesta con texto de 3 a 500 caracteres, entonces se guarda y se muestra debajo de su comentario padre.
- CA-2. Dado que el texto de la respuesta supera los 500 caracteres, cuando envío, entonces no se guarda nada y se muestra el mensaje "La respuesta no puede superar los 500 caracteres".
- CA-3. Dado que el texto de la respuesta está vacío, es solo espacios o tiene menos de 3 caracteres, cuando envío, entonces no se guarda nada y se muestra el mensaje "La respuesta debe tener al menos 3 caracteres".
- CA-4. Dado que ya existe una respuesta, cuando intento responderle a esa respuesta, entonces el sistema no lo permite (RN-003).

Fuera de alcance de esta feature: responder a una respuesta (anidamiento de más de un nivel).

### F-MOD-001: Borrar un comentario ofensivo

Como moderador, quiero borrar un comentario ofensivo, para mantener la calidad de la conversación.

Criterios de aceptación
- CA-1. Dado que un comentario existe y quien lo ve es moderador, cuando lo borra, entonces el comentario y sus respuestas dejan de mostrarse en el listado.
- CA-2. Dado que quien lo ve no es moderador, cuando intenta borrarlo, entonces el sistema no se lo permite (RN-005).

Fuera de alcance de esta feature: la v1 no construye login ni verificación real del rol de moderador; esa verificación queda para una versión posterior (ver D-03 en design.md).

## 6. Alcance

DENTRO del alcance (v1): comentarios, respuestas de 1 nivel, listado ordenado, validación de 3 a 500 caracteres, la regla de que solo un moderador borra (sin verificación de login).

FUERA del alcance (futuro): autenticación, edición, likes, reacciones, rich text, paginación, roles, borrado funcional de comentarios.

## 7. Pendientes

- Formato exacto de fecha a mostrar en pantalla.
