<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $carlos = User::create([
            'nombre' => 'Carlos',
            'apellido' => 'Mendoza',
            'email' => 'carlos@equipo.com',
            'username' => 'cmendoza',
            'telefono' => '4921002233',
            'password' => 'password123',
        ]);

        $mariana = User::create([
            'nombre' => 'Mariana',
            'apellido' => 'López',
            'email' => 'mariana@equipo.com',
            'username' => 'mlopez',
            'telefono' => '4922004455',
            'password' => 'password123',
        ]);

        $roberto = User::create([
            'nombre' => 'Roberto',
            'apellido' => 'Castro',
            'email' => 'roberto@equipo.com',
            'username' => 'rcastro',
            'telefono' => '4923006677',
            'password' => 'password123',
        ]);

        $sofia = User::create([
            'nombre' => 'Sofía',
            'apellido' => 'Ramírez',
            'email' => 'sofia@equipo.com',
            'username' => 'sramirez',
            'telefono' => '4924008899',
            'password' => 'password123',
        ]);

        // Proyecto 1: Encargado Carlos, Colaboradores Mariana y Roberto (Sofía NO tiene acceso)
        $p1 = Project::create([
            'nombre' => 'Plataforma E-Commerce v2',
            'descripcion' => 'Rediseño integral de la tienda en línea con gestión de inventario en tiempo real, carrito persistente y pasarela de pagos.',
            'status' => Project::STATUS_EN_PROCESO,
            'encargado_id' => $carlos->id,
        ]);
        $p1->collaborators()->attach([$mariana->id, $roberto->id]);

        $p1->recordHistory($carlos, 'proyecto_creado', 'Creó el proyecto "Plataforma E-Commerce v2" con estado inicial "Agendado".');
        $p1->recordHistory($carlos, 'colaborador_agregado', 'Agregó a Mariana López (@mlopez) como colaborador del proyecto.');
        $p1->recordHistory($carlos, 'colaborador_agregado', 'Agregó a Roberto Castro (@rcastro) como colaborador del proyecto.');
        $p1->recordHistory($carlos, 'proyecto_estado', 'Cambió el estado del proyecto de "Agendado" a "En proceso".');

        $t1 = $p1->tasks()->create([
            'nombre' => 'Diseño de base de datos relacional',
            'descripcion' => 'Modelado de tablas normalizadas para catálogo, pedidos, clientes e índices de rendimiento.',
            'encargado_id' => $carlos->id,
            'status' => Task::STATUS_FINALIZADO,
            'horas_estimadas' => 6.00,
            'horas_reales' => 5.50,
            'finalizada_at' => now()->subDays(2),
        ]);
        $p1->recordHistory($carlos, 'tarea_creada', "Creó la tarea \"{$t1->nombre}\" (asignada a Carlos Mendoza, 6 h estimadas).");
        $p1->recordHistory($carlos, 'tarea_finalizada', "Finalizó la tarea \"{$t1->nombre}\" (Estimadas: 6 h | Reales: 5.5 h — 0.5 h menos de lo estimado).");

        $t2 = $p1->tasks()->create([
            'nombre' => 'API REST de catálogo y carrito',
            'descripcion' => 'Endpoints validados para búsqueda, filtros por categoría y cálculo de totales del carrito.',
            'encargado_id' => $mariana->id,
            'status' => Task::STATUS_EN_REVISION,
            'horas_estimadas' => 8.00,
        ]);
        $p1->recordHistory($carlos, 'tarea_creada', "Creó la tarea \"{$t2->nombre}\" (asignada a Mariana López, 8 h estimadas).");
        $p1->recordHistory($mariana, 'tarea_estado', "Cambió el estado de la tarea \"{$t2->nombre}\" de \"En proceso\" a \"En revisión\".");

        $t3 = $p1->tasks()->create([
            'nombre' => 'Integración de pasarela de pagos',
            'descripcion' => 'Conexión con webhook de pagos, manejo de reembolsos y registro de transacciones.',
            'encargado_id' => $roberto->id,
            'status' => Task::STATUS_EN_PROCESO,
            'horas_estimadas' => 10.00,
        ]);
        $p1->recordHistory($carlos, 'tarea_creada', "Creó la tarea \"{$t3->nombre}\" (asignada a Roberto Castro, 10 h estimadas).");
        $p1->recordHistory($roberto, 'tarea_estado', "Cambió el estado de la tarea \"{$t3->nombre}\" de \"Agendado\" a \"En proceso\".");

        $t4 = $p1->tasks()->create([
            'nombre' => 'Pruebas de carga y seguridad',
            'descripcion' => 'Validación de formularios, pruebas CSRF, estrés de endpoints y documentación final.',
            'encargado_id' => null,
            'status' => Task::STATUS_AGENDADO,
            'horas_estimadas' => 5.00,
        ]);
        $p1->recordHistory($carlos, 'tarea_creada', "Creó la tarea \"{$t4->nombre}\" (sin asignar, 5 h estimadas).");

        // Proyecto 2: Encargado Mariana, Colaboradores Carlos y Roberto
        $p2 = Project::create([
            'nombre' => 'App Móvil de Inventario',
            'descripcion' => 'Aplicación para control de almacén con lectura de códigos QR y sincronización con bodega central.',
            'status' => Project::STATUS_EN_PROCESO,
            'encargado_id' => $mariana->id,
        ]);
        $p2->collaborators()->attach([$carlos->id, $roberto->id]);

        $p2->recordHistory($mariana, 'proyecto_creado', 'Creó el proyecto "App Móvil de Inventario" con estado inicial "En proceso".');
        $p2->recordHistory($mariana, 'colaborador_agregado', 'Agregó a Carlos Mendoza (@cmendoza) como colaborador del proyecto.');
        $p2->recordHistory($mariana, 'colaborador_agregado', 'Agregó a Roberto Castro (@rcastro) como colaborador del proyecto.');

        $p2->tasks()->create([
            'nombre' => 'Pantallas de login y perfil',
            'descripcion' => 'Interfaz de autenticación, validaciones de campos y recuperación de sesión.',
            'encargado_id' => $mariana->id,
            'status' => Task::STATUS_FINALIZADO,
            'horas_estimadas' => 4.00,
            'horas_reales' => 4.50,
            'finalizada_at' => now()->subDay(),
        ]);

        $p2->tasks()->create([
            'nombre' => 'Escáner QR de productos',
            'descripcion' => 'Módulo de cámara para lectura rápida de etiquetas y consulta de existencias.',
            'encargado_id' => $carlos->id,
            'status' => Task::STATUS_EN_PROCESO,
            'horas_estimadas' => 7.50,
        ]);

        $p2->tasks()->create([
            'nombre' => 'Sincronización offline con caché local',
            'descripcion' => 'Almacenamiento temporal cuando no hay red y envío automático al reconectar.',
            'encargado_id' => $carlos->id,
            'status' => Task::STATUS_AGENDADO,
            'horas_estimadas' => 9.00,
        ]);

        $p2->recordHistory($mariana, 'tarea_finalizada', 'Finalizó la tarea "Pantallas de login y perfil" (Estimadas: 4 h | Reales: 4.5 h — +0.5 h sobre lo estimado).');
        $p2->recordHistory($carlos, 'tarea_asignada', 'Se auto-asignó la tarea "Escáner QR de productos".');

        // Proyecto 3: Proyecto ya Finalizado (todas sus tareas están terminadas)
        $p3 = Project::create([
            'nombre' => 'Auditoría de Servidores Q4',
            'descripcion' => 'Revisión preventiva de respaldos automatizados, certificados SSL y monitoreo de recursos.',
            'status' => Project::STATUS_FINALIZADO,
            'encargado_id' => $carlos->id,
        ]);
        $p3->collaborators()->attach([$sofia->id]);

        $p3->tasks()->create([
            'nombre' => 'Respaldo automatizado de bases de datos',
            'descripcion' => 'Configuración de respaldos diarios cifrados y prueba de restauración.',
            'encargado_id' => $carlos->id,
            'status' => Task::STATUS_FINALIZADO,
            'horas_estimadas' => 3.00,
            'horas_reales' => 3.00,
            'finalizada_at' => now()->subDays(4),
        ]);

        $p3->tasks()->create([
            'nombre' => 'Renovación de certificados SSL',
            'descripcion' => 'Actualización de certificados TLS y verificación de redirección HTTPS.',
            'encargado_id' => $sofia->id,
            'status' => Task::STATUS_FINALIZADO,
            'horas_estimadas' => 2.00,
            'horas_reales' => 1.75,
            'finalizada_at' => now()->subDays(3),
        ]);

        $p3->recordHistory($carlos, 'proyecto_creado', 'Creó el proyecto "Auditoría de Servidores Q4" con estado inicial "Agendado".');
        $p3->recordHistory($carlos, 'colaborador_agregado', 'Agregó a Sofía Ramírez (@sramirez) como colaborador del proyecto.');
        $p3->recordHistory($carlos, 'tarea_finalizada', 'Finalizó la tarea "Renovación de certificados SSL" (Estimadas: 2 h | Reales: 1.75 h).');
        $p3->recordHistory($carlos, 'proyecto_finalizado', 'Cambió el estado del proyecto de "En proceso" a "Finalizado".');
    }
}
