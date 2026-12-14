# TP2 Full-Stack — Ficha 4: Gimnasio

Aplicación web completa (**Backend en PHP 8+ con PDO/MySQL + Frontend en HTML5, CSS3 y JavaScript**) correspondiente al dominio **Ficha 4: Gimnasio** del Trabajo Práctico 2 de la carrera **Programador y Diseñador Web Profesional (IAC Paraná)**.

* **Estudiante:** Ignacio Andrés Avilés Peltzer
* **Repositorio:** [`nachoaviles09/tp2-aviles`](https://github.com/nachoaviles09/tp2-aviles)

---

## Descripción del sistema

El sistema gestiona los **socios**, los **entrenadores** y las **clases grupales** de un gimnasio conectando una interfaz dinámica en JavaScript con una API REST en PHP y una base de datos relacional **MySQL** (`tp2_gimnasio`).

### Características principales
* **Persistencia relacional (`MySQL`):** Tres tablas (`entrenadores`, `socios` y `clases_grupales`) vinculadas mediante clave primaria autoincremental y clave foránea (`entrenador_id`).
* **Reutilización del modelo POO:** Conserva las clases del TP1 (`Persona`, `Entrenador`, `Socio` y `ClaseGrupal`) con `declare(strict_types=1);` y validaciones centralizadas en los setters.
* **Regla de negocio sobre la base de datos:** El endpoint de inscripción instancia `ClaseGrupal`, ejecuta `inscribir()` y actualiza `inscriptos` en la tabla; si la clase está completa (`inscriptos === cupoMaximo`), responde código HTTP **`409`** con `"No hay cupo disponible"`.
* **Validación en tres capas:** En el formulario del cliente (JavaScript), en los setters del modelo (PHP) y mediante restricciones/clave foránea en MySQL.
* **Consultas de agregación y filtros SQL:** Filtrado dinámico desde el servidor (`LIKE` por nombre, día exacto y disponibilidad) y panel de resumen general (`COUNT` y `SUM`).

---

## Estructura del proyecto

```text
tp2-aviles/
├── backend/
│   ├── api/
│   │   ├── clases_grupales_listar.php   # GET: listado con JOIN a entrenadores y filtros SQL
│   │   ├── entrenadores_listar.php      # GET: listado y filtro por especialidad
│   │   ├── clase_grupal_crear.php       # POST: alta validada (HTTP 201 / 422)
│   │   ├── clase_grupal_modificar.php   # POST: edición por ID (HTTP 200 / 404 / 422)
│   │   ├── clase_grupal_eliminar.php    # POST: baja por ID (HTTP 200 / 404)
│   │   ├── inscribir.php                # POST: regla de negocio de cupos (HTTP 200 / 404 / 409)
│   │   └── resumen.php                  # GET: métricas totales con COUNT y SUM
│   ├── clases/
│   │   ├── Persona.php                  # Clase base con atributos protegidos (#)
│   │   ├── Entrenador.php               # Clase hija (hereda de Persona)
│   │   ├── Socio.php                    # Clase hija (hereda de Persona)
│   │   └── ClaseGrupal.php              # Clase independiente con regla de negocio
│   ├── config/
│   │   └── conexion.php                 # Conexión PDO a MySQL (utf8mb4)
│   └── sql/
│       └── database.sql                 # Script de creación de base, tablas y datos iniciales
├── frontend/
│   ├── index.html                       # Estructura semántica: resumen, tablas y formulario
│   ├── css/
│   │   └── estilos.css                  # Diseño responsivo, grillas, badges y alertas
│   └── js/
│       └── app.js                       # Peticiones fetch, filtros SQL, CRUD e inscripciones
└── README.md                            # Documentación del proyecto
```

---

## Endpoints del Backend (`backend/api/`)

Todos los endpoints responden en formato **JSON** (`Content-Type: application/json; charset=utf-8`):

| Archivo | Método | Parámetros | Respuestas HTTP |
| :--- | :---: | :--- | :--- |
| `clases_grupales_listar.php` | `GET` | `buscar`, `dia`, `con_cupo=1` (opcionales) | `200` arreglo JSON con `entrenador_nombre` (`JOIN`) |
| `entrenadores_listar.php` | `GET` | `especialidad` (opcional) | `200` arreglo JSON de entrenadores |
| `clase_grupal_crear.php` | `POST` | `nombre`, `dia`, `cupoMaximo`, `inscriptos`, `entrenador_id` | `201` `{"ok": true, "clase_grupal_id": ...}` · `422` error de validación / FK |
| `clase_grupal_modificar.php` | `POST` | `clase_grupal_id` + campos de la clase | `200` `{"ok": true}` · `404` no existe · `422` dato inválido |
| `clase_grupal_eliminar.php` | `POST` | `clase_grupal_id` | `200` `{"ok": true}` · `404` no existe · `422` ID inválido |
| `inscribir.php` | `POST` | `clase_grupal_id` | `200` `{"ok": true, "inscriptos": ..., "cuposDisponibles": ...}` · `404` · `409` sin cupo |
| `resumen.php` | `GET` | Sin parámetros | `200` `{"total": ..., "inscriptosTotales": ..., "cuposTotales": ...}` |

---

## Instalación y ejecución en local (XAMPP)

1. **Ubicar el proyecto:** Clonar o copiar la carpeta `tp2-aviles` dentro de `C:\xampp\htdocs\`.
2. **Iniciar servicios:** Abrir el panel de control de **XAMPP** y encender **Apache** y **MySQL**.
3. **Crear la base de datos:**
   * Abrir **phpMyAdmin** (`http://localhost/phpmyadmin`) o **MySQL Workbench**.
   * Ejecutar el script completo `backend/sql/database.sql` (crea la base `tp2_gimnasio`, las 3 tablas e inserta 8 entrenadores, 8 socios y 8 clases grupales).
4. **Configurar credenciales (si corresponde):**
   * En `backend/config/conexion.php`, la contraseña por defecto está vacía (`$clave = '';`). Si tu servidor MySQL local utiliza contraseña, actualizala en ese archivo antes de ejecutar.
5. **Abrir la aplicación en el navegador:**
   * Ingresar a `http://localhost/tp2-aviles/frontend/index.html` *(es necesario abrirlo mediante `http://localhost/...` para que funcionen las peticiones `fetch`)*.
