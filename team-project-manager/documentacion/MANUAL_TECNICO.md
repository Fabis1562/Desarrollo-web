# Manual Técnico — Team Project Manager (Laravel 12 / MySQL 8)

**Materia:** Programación Web — 7mo Semestre (Ago-Dic 2026)  
**Docente:** Ivan Torres  
**Stack Técnico:** Laravel 12.70.2 · PHP 8.2.12 · MySQL 8.0 (InnoDB, `utf8mb4_unicode_ci`) · Blade + CSS3  
**Base de Datos:** `team_project_manager`  
**Ubicación:** `C:\\xampp\\htdocs\\Desarollo_web\\team-project-manager`

---

## 1. Arquitectura MVC y Diagrama de Capas

![Figura 1: Arquitectura MVC](../capturas/diag_01_arquitectura_mvc.png)

El sistema implementa una arquitectura MVC limpia con 5 controladores (`AuthController`, `DashboardController`, `UserController`, `ProjectController`, `TaskController`), 4 modelos Eloquent (`User`, `Project`, `Task`, `ProjectHistory`), 18 plantillas Blade y 32 rutas protegidas por middlewares `guest` y `auth`.

---

## 2. Diseño de Base de Datos y Diagrama Entidad-Relación

![Figura 2: Diagrama Entidad-Relación](../capturas/diag_02_diagrama_er.png)

### Tablas de Negocio
1. **`users`**: `id` (PK), `nombre`, `apellido`, `email` (UK), `username` (UK), `telefono`, `password` (Bcrypt), `remember_token`, timestamps.
2. **`projects`**: `id` (PK), `nombre`, `descripcion`, `status` (`agendado`, `en_proceso`, `finalizado`), `encargado_id` (FK → `users.id` `CASCADE`), timestamps.
3. **`project_user`**: `id` (PK), `project_id` (FK `CASCADE`), `user_id` (FK `CASCADE`), `UNIQUE(project_id, user_id)`, timestamps.
4. **`tasks`**: `id` (PK), `project_id` (FK `CASCADE`), `nombre`, `descripcion`, `encargado_id` (FK → `users.id` `SET NULL`), `status` (`agendado`, `en_proceso`, `en_revision`, `finalizado`), `horas_estimadas` (`DECIMAL(8,2)`), `horas_reales` (`DECIMAL(8,2)` NULL), `finalizada_at`, timestamps.
5. **`project_histories`**: `id` (PK), `project_id` (FK `CASCADE`), `user_id` (FK `SET NULL`), `accion`, `detalle`, timestamps.

---

## 3. Flujo de Estados y Control de Permisos

![Figura 3: Flujo de Estados y Reglas de Cierre](../capturas/diag_03_flujo_estados.png)

* **Regla 4 (Acceso estricto):** `ProjectController::authorizeAccess()` aborta con `403` si `!$proyecto->hasMember(Auth::user())`.
* **Regla 5 y Responsable Exclusivo:** `Task::canChangeWorkflowStatus()` restringe el cambio entre `agendado`, `en_proceso` y `en_revision` exclusivamente al responsable asignado (`encargado_id === auth()->id()`); `Task::canBeFinalizedBy()` restringe la transición a `finalizado` exclusivamente al Encargado del proyecto.
* **Regla 7 (Cierre de proyecto):** `Project::canBeFinalized()` exige `unfinishedTasksCount() === 0`.
* **Regla 9 (Horas reales):** Al finalizar una tarea se exige `horas_reales` (`required|numeric|gt:0|max:9999.99`) y se calcula `diferencia_horas = round(horas_reales - horas_estimadas, 2)`.
* **Extra (`GET /mis-tareas`):** `TaskController@myTasks` ordena todas las tareas asignadas al usuario logueado mediante `ORDER BY FIELD(status, 'agendado', 'en_proceso', 'en_revision', 'finalizado')`.

---

## 4. Seguridad, Validación y Evidencias Técnicas

* **Validación estricta en español (`lang/es/validation.php`):** regex Unicode para nombres, formato RFC de email, unicidad en `email` y `username`, `step="0.01"` + `numeric|gt:0` para horas, y middlewares `TrimStrings` + `ConvertEmptyStringsToNull`.
* **Manejo de HTTP 419 (`bootstrap/app.php`):** intercepta `TokenMismatchException` y `HttpException(419)` para redirigir limpiamente sin pantalla rota.
* **Sesiones:** `SESSION_DRIVER=database`, `SESSION_LIFETIME=480`, Bcrypt con 12 rondas.

![Figura 4: Validación Estricta](../capturas/12_validacion_formulario.png)

![Figura 5: Bloqueo 403](../capturas/17_acceso_denegado_403.png)

![Figura 6: Modal Horas Reales](../capturas/10_modal_finalizar_tarea.png)

![Figura 7: Auditoría Historial](../capturas/13_proyecto_historial.png)

---

## 5. Instalación y Despliegue

```powershell
cd C:\xampp\htdocs\Desarollo_web\team-project-manager
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan optimize:clear
php artisan serve
```

Acceso: `http://127.0.0.1:8000` o vía XAMPP en `http://localhost/Desarollo_web/team-project-manager/public/`.
