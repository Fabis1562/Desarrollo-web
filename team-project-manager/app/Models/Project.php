<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Project extends Model
{
    use HasFactory;

    public const STATUS_AGENDADO = 'agendado';
    public const STATUS_EN_PROCESO = 'en_proceso';
    public const STATUS_FINALIZADO = 'finalizado';

    public const STATUSES = [
        self::STATUS_AGENDADO => 'Agendado',
        self::STATUS_EN_PROCESO => 'En proceso',
        self::STATUS_FINALIZADO => 'Finalizado',
    ];

    protected $fillable = [
        'nombre',
        'descripcion',
        'status',
        'encargado_id',
    ];

    public function encargado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encargado_id');
    }

    public function collaborators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'project_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ProjectHistory::class, 'project_id')
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isManager(?User $user): bool
    {
        return $user !== null && (int) $this->encargado_id === (int) $user->id;
    }

    public function isCollaborator(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        if ($this->relationLoaded('collaborators')) {
            return $this->collaborators->contains('id', $user->id);
        }

        return $this->collaborators()->where('users.id', $user->id)->exists();
    }

    public function hasMember(?User $user): bool
    {
        return $this->isManager($user) || $this->isCollaborator($user);
    }

    public function allMembers(): Collection
    {
        $this->loadMissing(['encargado', 'collaborators']);

        $members = collect();
        if ($this->encargado) {
            $members->push($this->encargado);
        }

        foreach ($this->collaborators as $collaborator) {
            if (! $members->contains('id', $collaborator->id)) {
                $members->push($collaborator);
            }
        }

        return $members;
    }

    public function unfinishedTasksCount(): int
    {
        if ($this->relationLoaded('tasks')) {
            return $this->tasks->where('status', '!=', Task::STATUS_FINALIZADO)->count();
        }

        return $this->tasks()->where('status', '!=', Task::STATUS_FINALIZADO)->count();
    }

    public function canBeFinalized(): bool
    {
        return $this->unfinishedTasksCount() === 0;
    }

    public function recordHistory(User $user, string $accion, string $detalle): ProjectHistory
    {
        return $this->histories()->create([
            'user_id' => $user->id,
            'accion' => $accion,
            'detalle' => $detalle,
        ]);
    }
}
