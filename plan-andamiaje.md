# plan-andamiaje.md — Andamiaje inicial de la App de Comentarios

## 1. Alcance y stack

- Cliente-servidor simple, **PHP vanilla + MySQL/MariaDB locales (XAMPP)**, sin login ni sesión. Origen: requirements.md §1; design.md §1.
- Tres flujos de la v1: crear comentario, listar, responder. Origen: F-COM-001, F-COM-002, F-RES-001.
- Cliente: **HTML+JS plano con `fetch`**; repite la validación para avisar. Origen: D-01 / regla 1.
- Nada de moderador ni borrado. Origen: regla 8 / RN-005 / D-03.

## 2. Estructura de carpetas y archivos

```
app_comentarios/
├── plan-andamiaje.md
├── public/
│   ├── index.html                    # Cliente: formulario + listado (F-COM-001, F-COM-002) — vacío: solo comentario con su responsabilidad
│   ├── app.js                        # Cliente repite validación y llama a la API (D-01) — vacío: solo comentario con su responsabilidad
│   └── api/
│       ├── comentario.php            # POST /api/comentario.php  (F-COM-001) — vacío: solo comentario con su responsabilidad
│       ├── comentarios.php           # GET  /api/comentarios.php (F-COM-002) — vacío: solo comentario con su responsabilidad
│       └── respuesta.php             # POST /api/respuesta.php   (F-RES-001) — vacío: solo comentario con su responsabilidad
├── src/
│   ├── Comentarios/moduloComentarios.php      # Módulo 1 (design.md §3) — vacío: solo comentario con su responsabilidad
│   ├── Respuestas/moduloRespuestas.php        # Módulo 2 (design.md §3) — vacío: solo comentario con su responsabilidad
│   ├── Persistencia/moduloPersistencia.php    # Módulo 3 (design.md §3) — vacío: solo comentario con su responsabilidad
│   └── Consulta/moduloConsultaOrden.php       # Módulo 4 (design.md §3) — vacío: solo comentario con su responsabilidad
├── config/
│   ├── conexion.php                  # Conexión MySQL — vacío: solo comentario con su responsabilidad, sin credenciales
│   └── reglas.php                    # Límites y mensajes únicos — vacío: solo comentario con lo que contendrá
└── db/
    └── esquema.sql                   # DDL Comentario y Respuesta
```

Sin `.htaccess` ni reglas de reescritura: las rutas usan el nombre real del archivo. Origen: pedido del usuario.

## 3. Los cuatro módulos (design.md §3) y su archivo

| Módulo (design.md §3) | Archivo | Justificación |
|---|---|---|
| Módulo de comentarios (recibe y valida) | `src/Comentarios/moduloComentarios.php` | design.md §3 / D-01 · reglas 1, 6 |
| Módulo de respuestas (recibe, valida y vincula) | `src/Respuestas/moduloRespuestas.php` | design.md §3 / RN-003 · reglas 4, 6 |
| Módulo de persistencia (guarda) | `src/Persistencia/moduloPersistencia.php` | design.md §3 / D-01 · regla 6 |
| Módulo de consulta y orden (lista) | `src/Consulta/moduloConsultaOrden.php` | design.md §3 / D-02, RN-004 · reglas 5, 6 |

El listado vive solo en `moduloConsultaOrden.php`. Origen: regla 6 / design.md §3.

## 4. DDL (solo Comentario y Respuesta, campos exactos)

Nombres exactos: id, autor, contenido, fechaCreacion, comentarioPadre. Origen: regla 9 / requirements.md §3. Sin campo de orden. Origen: regla 5 / D-02. Sin `ON DELETE` (borrado fuera de alcance). Origen: regla 8.

```sql
CREATE DATABASE IF NOT EXISTS app_comentarios
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE app_comentarios;

CREATE TABLE Comentario (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  autor         VARCHAR(100) NOT NULL,   -- largo provisional, ver "Supuestos pendientes"
  contenido     TEXT         NOT NULL,
  fechaCreacion DATETIME     NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE Respuesta (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  comentarioPadre INT          NOT NULL,
  autor           VARCHAR(100) NOT NULL,   -- largo provisional, ver "Supuestos pendientes"
  contenido       TEXT         NOT NULL,
  fechaCreacion   DATETIME     NOT NULL,
  CONSTRAINT fk_respuesta_comentario
    FOREIGN KEY (comentarioPadre) REFERENCES Comentario(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 5. Endpoints (archivos vacíos, solo responsabilidad)

| Archivo | Método y ruta | Responsabilidad | Origen |
|---|---|---|---|
| `public/api/comentario.php` | POST /api/comentario.php | Recibir y validar un comentario nuevo; responder JSON | F-COM-001 · D-01 · regla 1 |
| `public/api/comentarios.php` | GET /api/comentarios.php | Devolver el listado ordenado con sus respuestas; responder JSON | F-COM-002 · D-02 · regla 5 |
| `public/api/respuesta.php` | POST /api/respuesta.php | Recibir, validar y vincular una respuesta a un comentario; responder JSON | F-RES-001 · RN-003 · regla 4 |

Cada endpoint: solo un encabezado con esa responsabilidad; sin lógica. Origen: pedido + regla 6.

## 6. Archivos vacíos de apoyo

Todos quedan vacíos: solo un comentario con su responsabilidad, sin interfaz, sin lógica y sin credenciales.

| Archivo | Comentario de responsabilidad | Origen |
|---|---|---|
| `public/index.html` | Formulario y listado del cliente | F-COM-001, F-COM-002 |
| `public/app.js` | Repite la validación y llama a la API por `fetch` | D-01 / regla 1 |
| `config/conexion.php` | Conexión a MySQL (sin credenciales todavía) | D-01 / regla 1 |
| `config/reglas.php` | Único lugar con el mínimo 3, el máximo 500 y los mensajes literales de requirements.md | D-01 · reglas 2 y 3 |

`config/reglas.php` existe para que los límites y los mensajes se definan **una sola vez** y el cliente los repita (mismo número, mismo mensaje). Origen: D-01 / reglas 2 y 3 de AGENTS.md.

## 7. Fuera de alcance (no se crea)

- Endpoint de borrado y cualquier simulación de moderador. Origen: regla 8 / D-03.
- Login, edición, likes, reacciones, paginación, caché, rich text. Origen: regla 7 / requirements.md §6.
- Campo de orden persistido. Origen: regla 5 / D-02.
- `.htaccess` y reglas de reescritura. Origen: pedido del usuario.

## 8. Supuestos pendientes

- **requirements.md no define la longitud del autor.** El `VARCHAR(100)` del DDL es un supuesto provisional, no un requisito. Lo decide el autor del proyecto antes de implementar.
- Unidad de conteo de los límites 3 y 500 (por símbolo visible / bytes). Supuesto provisional: símbolo visible, descartando espacios del principio y del final. Origen: design.md §5 / regla 10.
- Doble clic en "enviar". Supuesto provisional: el cliente deshabilita el botón; el servidor no deduplica. Origen: design.md §5 / regla 10.
- Zona horaria de la fecha visible. Supuesto provisional: hora local del servidor, sin conversión. Origen: design.md §5 / regla 10.
