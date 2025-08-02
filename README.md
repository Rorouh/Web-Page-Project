# Museo Británico Online — Proyecto de Programación Web

> **Asignatura:** Programación Web (3ºA1 – Ingeniería Informática)
> **Autor:** Miguel Ángel López Sánchez
> **Stack:** PHP 8 · MySQL 8 · JavaScript ES6 · HTML 5 · CSS 3
> **Tema:** Portal interactivo para la exploración de la colección del Museo Británico con gestión de usuarios y back‑office de obras.

---

## 1 · Visión general

Este proyecto implementa un **sistema de información completo** para un museo, compuesto por:

* **Frontend**: interfaz responsive que permite a visitantes y administradores navegar por obras, exposiciones, experiencias y servicios de visita.
* **Backend PHP**: renderizado dinámico, autenticación de usuarios, filtrado de obras y CRUD protegido para el rol *admin*.
* **Persistencia MySQL**: tablas normalizadas para `usuarios`, `obras`, `imagenes`, `experiencias` y estadísticas de visita.
* **JavaScript**: interactividad (widgets *hover*, previsualización de imágenes, validación de formularios) y mejoras UX.

---

## 2 · Arquitectura

```mermaid
graph TD
    subgraph Cliente
        A[index.php] -->|fetch / render| CSS[estilos.css]
        A --> JS[widgets & validation.js]
    end
    subgraph Servidor PHP
        index.php -->|include| Aut[autenticacion.inc]
        coleccion[coleccion.php] --> ColecClass[Coleccion.inc]
        crear[crear_obra.php] --> Aut
    end
    ColecClass -->|SELECT/INSERT| DB[(MySQL 8)]
    Aut --> DB
```

**Flujo básico**:  usuario → *index* (sesión) → encuentra menú → accede a colección (filtros/paginación) → detalla obra o inicia sesión → si *admin*, crea/edita obra.

---

## 3 · Estructura del proyecto

```
.
├── autenticacion.inc          # Clase Autenticacion (login, roles, icono)
├── Coleccion.inc              # Clase Coleccion (filtros, paginado, SELECT)
├── conexion.php               # Parámetros MySQL (PDO)
├── index.php                  # Portada + login rápido
├── coleccion.php              # Catálogo con filtros Temas/Autores/Siglos
├── crear_obra.php             # Alta de obras (solo admin)
├── mostrar_obras.php          # Detalle de obra
├── experiencias.php           # Reseñas de usuarios (tabla Experiencias)
├── exposiciones.php           # Muestras temporales
├── visita.php                 # Información de entradas y mapa (PDF)
├── contacto.php / formulario.php
├── inicio_sesion.php / registro_usuario.php / cerrar_sesion.php
├── estilos.css                # Diseño general + grid collection
├── imagenes/                  # Recursos gráficos y miniaturas
└── docs/
    └── Practica2.pdf          # Memoria académica (análisis detallado)
```

---

## 4 · Base de datos

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(20) UNIQUE,
    pass VARCHAR(255),
    tipo ENUM('visitante','admin') DEFAULT 'visitante',
    avatar TINYINT DEFAULT 1
);

CREATE TABLE obras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    autor VARCHAR(255),
    siglo VARCHAR(10),
    tema VARCHAR(100),
    imagen VARCHAR(255),
    descripcion TEXT
);

CREATE TABLE experiencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    comentario TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);
```

> El resto de tablas (`imagenes`, estadísticas) se encuentran en *docs/schema.sql*.

---

## 5 · Funcionalidades clave

| Módulo               | Archivo(s)                                                       | Descripción                                                                                   |
| -------------------- | ---------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| **Autenticación**    | `registro_usuario.php`, `inicio_sesion.php`, `autenticacion.inc` | Alta y login con sesiones PHP, protección contra *SQLi* mediante `mysqli_real_escape_string`. |
| **Catálogo**         | `coleccion.php`, `Coleccion.inc`, `menu_coleccion.inc`           | Filtros dinámicos (autor, tema, siglo) y paginación (9 obras/página).                         |
| **Detalle**          | `mostrar_obras.php`                                              | Vista ampliada de obra seleccionada por `id`.                                                 |
| **Gestión de obras** | `crear_obra.php`                                                 | Formulario admin con previsualización JS de imagen y validación.                              |
| **Experiencias**     | `experiencias.php`                                               | Comentarios de usuarios con requisito de login y paginado 9×9.                                |
| **Widgets**          | `widget_obras.js`                                                | Tooltip *hover* sobre miniaturas de colección.                                                |
| **Validación**       | `registro.js`, `crear_obra.js`                                   | Comprobaciones de longitud, email y contraseña antes de enviar.                               |
| **Perfil**           | bloque en `index.php`                                            | Cambio de avatar (2 opciones) almacenado en BD.                                               |

---

## 6 · Instalación rápida

```bash
# 1. Clonar
$ git clone https://github.com/usuario/museo-britanico.git && cd museo-britanico

# 2. Arrancar MySQL (Docker)
$ docker run -d --name museo-db -e MYSQL_ROOT_PASSWORD=secret -e MYSQL_DATABASE=museo -p 3306:3306 mysql:8

# 3. Importar esquema
$ mysql -h 127.0.0.1 -u root -p museo < docs/schema.sql

# 4. Configurar conexión
$ cp conexion.php.example conexion.php  # editar host, usuario y pass

# 5. Ejecutar servidor de desarrollo
$ php -S localhost:8000

# 6. Navegar a http://localhost:8000
```

---

## 7 · Seguridad y buenas prácticas

* Uso de **prepared statements** pendiente (actual versión usa `real_escape_string`).
* Contraseñas **hasheadas** con `password_hash()` (coste 12).
* Variables sensibles aisladas en `conexion.php` o variables de entorno.
* Carpeta `.git` excluida en despliegues.

---

## 8 · Roadmap

* Migrar consultas a **PDO** + sentencias preparadas.
* Panel de administración completo (editar/eliminar obras, subir nuevas imágenes).
* API JSON con **AJAX** para filtros sin recargar página.
* Test unitarios (`PHPUnit`) y CI en GitHub Actions.
* Internacionalización (ES/EN) con archivos `.po`.

---

## 9 · Licencia

Código fuente bajo licencia **MIT**. Imágenes pertenecen al dominio público o © Museo Británico.

---

> *Para más detalles revisa la memoria «Practica2.pdf», donde se explica paso a paso la implementación y se incluyen diagramas ER y capturas de pantalla.*
