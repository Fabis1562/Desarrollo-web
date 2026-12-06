<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('nombre', 150);
            $table->text('descripcion');
            $table->foreignId('encargado_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['agendado', 'en_proceso', 'en_revision', 'finalizado'])->default('agendado');
            $table->decimal('horas_estimadas', 8, 2);
            $table->decimal('horas_reales', 8, 2)->nullable();
            $table->timestamp('finalizada_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
