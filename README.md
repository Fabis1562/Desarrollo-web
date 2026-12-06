# 🌐 Proyectos de Desarrollo Web

Repositorio con proyectos y prácticas de backend en **Laravel 12**, **PHP 8** y **MySQL** para entornos XAMPP, incluyendo el Proyecto Final Avanzado, APIs RESTful probadas con Postman y documentación técnica y de usuario.

---

## 📁 Proyectos Incluidos

### 1. 🚀 [team-project-manager](team-project-manager/) — Proyecto Final Avanzado: Gestor de Proyectos en Equipo (Laravel 12)
Aplicación colaborativa MVC completa con interfaz moderna (Modo Claro/Oscuro y Tablero Kanban):
* **Módulos:** Login/Registro, CRUD de Usuarios (5 campos), CRUD de Proyectos y Colaboradores, CRUD de Tareas con 4 estados reversibles y contraste de **Horas Estimadas vs. Horas Reales**, **Historial de Actividad** por proyecto, control de acceso estricto (`403`) y vista dedicada **Mis Tareas Pendientes** (`/mis-tareas`).
* **Manual de Usuario:** [Word (.docx)](team-project-manager/MANUAL_DE_USUARIO_TEAM_PROJECT_MANAGER.docx) | [Markdown](team-project-manager/documentacion/MANUAL_DE_USUARIO.md)
* **Manual Técnico:** [Word (.docx)](team-project-manager/MANUAL_TECNICO_TEAM_PROJECT_MANAGER.docx) | [Markdown](team-project-manager/documentacion/MANUAL_TECNICO.md)

### 2. 📦 [Usuario-Producto](Usuario-Producto/) — Sistema de Gestión con API REST (5 Campos)
Sistema con validación estricta y arquitectura relacional:
* **Entidad Usuarios (5 campos):** `id`, `nombre`, `email`, `telefono`, `direccion`. Al consultar un usuario por ID (`GET api/usuarios.php?id=X`), se muestran **únicamente los datos de ese usuario**.
* **Entidad Productos (5 campos):** `id`, `nombre`, `precio`, `stock`, `usuario_id`. Al consultar los productos de un cliente (`GET api/productos.php?usuario_id=X`), se muestran **los productos del cliente y los 5 campos del cliente**.
* **Postman Collection:** [Postman_Collection_Usuarios_Productos.json](Usuario-Producto/Postman_Collection_Usuarios_Productos.json).
* **Manual Técnico:** [Word (.docx)](Usuario-Producto/MANUAL_TECNICO_USUARIOS_PRODUCTOS.docx) | [Markdown](Usuario-Producto/MANUAL_TECNICO.md).

### 3. 🎓 [Tarea](Tarea/) — Sistema de Control Escolar
Gestión de alumnos con cálculo antropométrico (IMC), autenticación por sesión y sentencias preparadas contra SQL Injection.

### 4. 👥 [CRUD_php](CRUD_php/) — CRUD Básico de Usuarios
Implementación inicial de operaciones Create, Read, Update y Delete con interfaz web y endpoints básicos.

---

## 🚀 Requisitos de Ejecución
* **XAMPP** (Apache 2.4+ y MariaDB/MySQL 8).
* **PHP** 8.2+ y **Composer** 2.x (para el proyecto en Laravel 12).
* **Postman** para pruebas de integración de endpoints REST.
