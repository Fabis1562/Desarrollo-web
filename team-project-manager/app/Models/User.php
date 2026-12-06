<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'username',
        'telefono',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }

    public function getInicialesAttribute(): string
    {
        $n = mb_substr(trim((string) $this->nombre), 0, 1);
        $a = mb_substr(trim((string) $this->apellido), 0, 1);

        return mb_strtoupper($n . $a);
    }

    public function getAvatarColorClassAttribute(): string
    {
        return 'avatar-c' . (((int) $this->id) % 6);
    }

    public function managedProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'encargado_id');
    }

    public function collaboratingProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_user')->withTimestamps();
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'encargado_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ProjectHistory::class, 'user_id');
    }

    public function accessibleProjectsQuery(): Builder
    {
        $userId = $this->id;

        return Project::query()->where(function (Builder $query) use ($userId) {
            $query->where('encargado_id', $userId)
                ->orWhereHas('collaborators', function (Builder $sub) use ($userId) {
                    $sub->where('users.id', $userId);
                });
        });
    }

    public function pendingAssignedTasksCount(): int
    {
        $accessibleProjectIds = $this->accessibleProjectsQuery()->pluck('id');

        return $this->assignedTasks()
            ->whereIn('project_id', $accessibleProjectIds)
            ->where('status', '!=', Task::STATUS_FINALIZADO)
            ->count();
    }
}
