# Manual de Usuario — Team Project Manager (Gestor de Proyectos en Equipo)

**Materia:** Programación Web — 7mo Semestre (Ago-Dic 2026)  
**Docente:** Ivan Torres  
**Versión del Sistema:** 2.0 (Interfaz Moderna, Modo Claro/Oscuro y Tablero Kanban)  
**URLs de Acceso:** `http://127.0.0.1:8000` | `http://localhost/Desarollo_web/team-project-manager/public/`

---

## 1. Introducción y Perfiles de Usuario

**Team Project Manager** es una aplicación web colaborativa en Laravel 12 y MySQL diseñada para administrar usuarios, proyectos, equipos colaboradores, tareas con 4 estados reversibles, contraste entre horas estimadas y horas reales invertidas, historial cronológico y un panel personal de **Mis Tareas Pendientes**.

### Matriz de Permisos por Rol en Cada Proyecto
| Acción | Encargado | Colaborador (Responsable) | Otro Colaborador | Usuario Externo |
| :--- | :---: | :---: | :---: | :---: |
| Ver proyecto, tareas e historial | Sí | Sí | Sí | No (403) |
| Editar / eliminar proyecto y gestionar colaboradores | Sí | No | No | No |
| Finalizar proyecto (con 0 tareas pendientes) | Sí | No | No | No |
| Crear tareas (proyecto activo) | Sí | Sí | Sí | No |
| Asignar tarea a cualquier miembro | Sí | No | No | No |
| Auto-asignarse tarea sin responsable (`+ Asignarme`) | Sí | Sí | Sí | No |
| Cambiar estado (`Agendado` ↔ `En proceso` ↔ `En revisión`) | Solo si es resp. | Sí | No | No |
| Finalizar tarea (registrando horas reales) | Sí (exclusivo) | No | No | No |

---

## 2. Cuentas de Prueba Precargadas
Todas las cuentas iniciales utilizan la contraseña **`password123`**:
* **Carlos Mendoza** (`cmendoza` / `carlos@equipo.com`) — Encargado de *Plataforma E-Commerce v2* y *Auditoría de Servidores Q4*; colaborador en *App Móvil de Inventario*.
* **Mariana López** (`mlopez` / `mariana@equipo.com`) — Encargada de *App Móvil de Inventario*; colaboradora en *Plataforma E-Commerce v2*.
* **Roberto Castro** (`rcastro` / `roberto@equipo.com`) — Colaborador en ambos proyectos activos.
* **Sofía Ramírez** (`sramirez` / `sofia@equipo.com`) — Externa en Proyecto 1 (ideal para comprobar el bloqueo `403`).

---

## 3. Módulo de Autenticación (Login y Registro)

### 3.1. Inicio de Sesión
Permite acceder usando **correo electrónico o nombre de usuario**, incluye botón para mostrar/ocultar contraseña y botones de relleno rápido para las cuentas demo.

![Figura 1: Inicio de Sesión](../capturas/01_login.png)

### 3.2. Registro de Nuevo Usuario (5 Campos Obligatorios)
Valida estrictamente **Nombre**, **Apellido**, **Correo**, **Nombre de usuario**, **Teléfono** y **Contraseña + Confirmación**.

![Figura 2: Registro de Usuario](../capturas/02_registro.png)

---

## 4. Panel Principal (Dashboard) y Modo Claro / Oscuro

Muestra un banner de saludo dinámico, 4 tarjetas KPI, vista previa de tareas pendientes, actividad reciente del equipo y proyectos recientes con barra de avance y pila de avatares. El botón de luna/sol en la barra superior cambia entre **Modo Claro** y **Modo Oscuro** guardando la preferencia.

![Figura 3: Dashboard Modo Claro](../capturas/03_dashboard_claro.png)

![Figura 4: Dashboard Modo Oscuro](../capturas/04_dashboard_oscuro.png)

---

## 5. Vista Dedicada: Mis Tareas Pendientes (`/mis-tareas`)

Accesible desde el botón destacado en el menú lateral (con contador en vivo) y en la barra superior. Concentra todas las tareas asignadas al usuario logueado en todos sus proyectos, ordenadas por estatus (`Agendado` → `En proceso` → `En revisión` → `Finalizado`), con pestañas de filtro y selector por proyecto.

![Figura 5: Mis Tareas Pendientes](../capturas/05_mis_tareas_pendientes.png)

---

## 6. Gestión de Proyectos, Colaboradores y Bloqueo 403

### 6.1. Listado y Creación de Proyectos
Cualquier usuario autenticado puede crear un proyecto convirtiéndose automáticamente en su **Encargado**.

![Figura 6: Listado de Proyectos](../capturas/06_proyectos_lista.png)

![Figura 7: Crear Proyecto](../capturas/07_proyecto_crear.png)

### 6.2. Control de Acceso Estricto (Regla #4)
Si un usuario externo (ej. Sofía Ramírez) intenta abrir `/proyectos/1`, el sistema muestra la pantalla **403 Acceso Restringido**.

![Figura 8: Acceso Denegado 403](../capturas/17_acceso_denegado_403.png)

---

## 7. Gestión de Tareas, Kanban, Responsable Exclusivo y Horas Reales

### 7.1. Vista Lista y Vista Tablero Kanban
Dentro de cada proyecto puedes alternar entre **Lista** y **Tablero Kanban (4 columnas)** y consultar el contraste visual entre horas estimadas y horas reales.

![Figura 9: Proyecto en Vista Lista](../capturas/08_proyecto_detalle_lista.png)

![Figura 10: Proyecto en Vista Tablero Kanban](../capturas/09_proyecto_detalle_kanban.png)

### 7.2. Creación de Tareas y Validación Estricta
Ningún formulario acepta campos vacíos o tipos inválidos; las alertas aparecen en español junto a cada campo.

![Figura 11: Crear Nueva Tarea](../capturas/11_tarea_crear.png)

![Figura 12: Validación Estricta de Formulario](../capturas/12_validacion_formulario.png)

### 7.3. Vista de Colaborador y Regla de Responsable Exclusivo
Un colaborador puede auto-asignarse tareas sin responsable (`+ Asignarme`) y mover estados **únicamente** en las tareas donde es responsable; las tareas de otros miembros aparecen en solo lectura y no ve acciones exclusivas del encargado.

![Figura 13: Vista Colaborador Roberto Castro](../capturas/16_vista_colaborador_roberto.png)

### 7.4. Finalización de Tarea y Horas Reales Invertidas (Reglas #5 y #9)
Al hacer clic en **`✓ Finalizar`** (solo disponible para el Encargado), el modal exige ingresar las horas reales invertidas y muestra el contraste en tiempo real.

![Figura 14: Modal Finalizar Tarea](../capturas/10_modal_finalizar_tarea.png)

---

## 8. Historial de Actividad del Proyecto (Regla #8)

Línea de tiempo detallada con filtros por acción y miembro, mostrando quién realizó cada operación y cuándo ocurrió.

![Figura 15: Historial del Proyecto](../capturas/13_proyecto_historial.png)

---

## 9. Administración de Usuarios (CRUD Completo)

Directorio con buscador, creación, perfil individual de los 5 campos, edición y eliminación protegida.

![Figura 16: Directorio CRUD de Usuarios](../capturas/14_usuarios_crud.png)

![Figura 17: Perfil de Usuario](../capturas/15_usuario_perfil.png)
