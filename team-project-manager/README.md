# 🚀 Team Project Manager (Gestor de Proyectos en Equipo)

Proyecto Final Avanzado desarrollado en **Laravel 12** y **MySQL 8** para la gestión integral de proyectos en equipo, colaboradores, tareas, estados reversibles, contraste de horas estimadas vs. reales, auditoría histórica y vista consolidada de **Mis Tareas Pendientes**.

---

## ✨ Funcionalidades Principales

* **Autenticación completa:** Login por correo electrónico o nombre de usuario, registro con 5 campos validados, cierre de sesión seguro y manejo amigable de sesiones expiradas (HTTP 419).
* **CRUD de Usuarios:** Nombre, Apellido, Correo, Nombre de usuario y Teléfono, con buscador y perfil detallado.
* **CRUD de Proyectos y Equipo:** El creador queda automáticamente como **Encargado**, puede gestionar colaboradores y solo puede finalizar el proyecto cuando todas sus tareas estén terminadas.
* **Control de Acceso Estricto (403):** Únicamente el encargado y los colaboradores de cada proyecto tienen acceso.
* **CRUD de Tareas con 4 Estados y Tablero Kanban:** `Agendado` ↔ `En proceso` ↔ `En revisión` (exclusivo del responsable asignado) y `Finalizado` (exclusivo del Encargado del proyecto, exigiendo **horas reales invertidas** para contrastarlas contra las **horas estimadas**).
* **Vista dedicada "Mis Tareas Pendientes" (`/mis-tareas`):** Reúne todas las tareas asignadas al usuario logueado en todos sus proyectos, ordenadas por estatus.
* **Historial por Proyecto:** Auditoría cronológica con filtros por miembro y tipo de evento.
* **Interfaz Moderna:** Modo Claro / Modo Oscuro con un clic, vista dual **Lista / Tablero Kanban**, avatares por color y validaciones en español.

---

## 📚 Documentación Incluida

* 📘 **Manual de Usuario:** [Word (.docx)](MANUAL_DE_USUARIO_TEAM_PROJECT_MANAGER.docx) | [Markdown](documentacion/MANUAL_DE_USUARIO.md)
* 🛠️ **Manual Técnico:** [Word (.docx)](MANUAL_TECNICO_TEAM_PROJECT_MANAGER.docx) | [Markdown](documentacion/MANUAL_TECNICO.md)
* 📸 **Capturas y Diagramas:** [`capturas/`](capturas/) (17 pantallas reales + 3 diagramas de arquitectura, ER y estados)

---

## ⚙️ Instalación Rápida

```bash
cd team-project-manager
composer install
cp .env.example .env
php artisan key:generate
# Configurar credenciales MySQL en .env y crear la BD 'team_project_manager'
php artisan migrate:fresh --seed
php artisan serve
```

Abrir en navegador: `http://127.0.0.1:8000` (o en XAMPP: `http://localhost/Desarollo_web/team-project-manager/public/`).

### Cuentas Demo (contraseña: `password123`)
* `cmendoza` (Encargado) · `mlopez` (Encargada / Colaboradora) · `rcastro` (Colaborador) · `sramirez` (Prueba bloqueo 403 en Proyecto 1).
