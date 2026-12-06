<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    public const STATUS_AGENDADO = 'agendado';
    public const STATUS_EN_PROCESO = 'en_proceso';
    public const STATUS_EN_REVISION = 'en_revision';
    public const STATUS_FINALIZADO = 'finalizado';

    public const STATUSES = [
        self::STATUS_AGENDADO => 'Agendado',
        self::STATUS_EN_PROCESO => 'En proceso',
        self::STATUS_EN_REVISION => 'En revisión',
        self::STATUS_FINALIZADO => 'Finalizado',
    ];

    public const COLLABORATOR_STATUSES = [
        self::STATUS_AGENDADO => 'Agendado',
        self::STATUS_EN_PROCESO => 'En proceso',
        self::STATUS_EN_REVISION => 'En revisión',
    ];

    protected $fillable = [
        'project_id',
        'nombre',
        'descripcion',
        'encargado_id',
        'status',
        'horas_estimadas',
        'horas_reales',
        'finalizada_at',
    ];

    protected function casts(): array
    {
        return [
            'horas_estimadas' => 'float',
            'horas_reales' => 'float',
            'finalizada_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function encargado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encargado_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isFinished(): bool
    {
        return $this->status === self::STATUS_FINALIZADO;
    }

    public function isAssignee(?User $user): bool
    {
        return $user !== null
            && $this->encargado_id !== null
            && (int) $this->encargado_id === (int) $user->id;
    }

    public function canChangeWorkflowStatus(?User $user, ?Project $project = null): bool
    {
        if ($user === null) {
            return false;
        }

        $project = $project ?? $this->project;
        if (! $project || $project->status === Project::STATUS_FINALIZADO) {
            return false;
        }

        if (! $this->isAssignee($user)) {
            return false;
        }

        if ($this->isFinished() && ! $project->isManager($user)) {
            return false;
        }

        return true;
    }

    public function canBeFinalizedBy(?User $user, ?Project $project = null): bool
    {
        if ($user === null) {
            return false;
        }

        $project = $project ?? $this->project;
        if (! $project || $project->status === Project::STATUS_FINALIZADO) {
            return false;
        }

        return ! $this->isFinished() && $project->isManager($user);
    }

    public function getDiferenciaHorasAttribute(): ?float
    {
        if ($this->horas_reales === null) {
            return null;
        }

        return round($this->horas_reales - $this->horas_estimadas, 2);
    }
}
