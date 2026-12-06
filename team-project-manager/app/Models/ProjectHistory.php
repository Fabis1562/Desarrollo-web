<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectHistory extends Model
{
    use HasFactory;

    public const ACTION_LABELS = [
        'proyecto_creado' => 'Proyecto creado',
        'proyecto_actualizado' => 'Proyecto actualizado',
        'proyecto_estado' => 'Estado del proyecto',
        'proyecto_finalizado' => 'Proyecto finalizado',
        'colaborador_agregado' => 'Colaborador agregado',
        'colaborador_eliminado' => 'Colaborador eliminado',
        'tarea_creada' => 'Tarea creada',
        'tarea_actualizada' => 'Tarea actualizada',
        'tarea_eliminada' => 'Tarea eliminada',
        'tarea_asignada' => 'Asignación de tarea',
        'tarea_estado' => 'Cambio de estado',
        'tarea_finalizada' => 'Tarea finalizada',
    ];

    protected $fillable = [
        'project_id',
        'user_id',
        'accion',
        'detalle',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getAccionLabelAttribute(): string
    {
        return self::ACTION_LABELS[$this->accion] ?? ucfirst(str_replace('_', ' ', (string) $this->accion));
    }

    public function getBadgeVariantAttribute(): string
    {
        return match ($this->accion) {
            'proyecto_creado', 'tarea_creada', 'colaborador_agregado' => 'indigo',
            'proyecto_finalizado', 'tarea_finalizada' => 'green',
            'colaborador_eliminado', 'tarea_eliminada' => 'red',
            'tarea_estado', 'proyecto_estado' => 'amber',
            'tarea_asignada' => 'sky',
            default => 'slate',
        };
    }
}
