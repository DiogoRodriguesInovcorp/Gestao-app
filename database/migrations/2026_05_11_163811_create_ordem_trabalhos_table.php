<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ordem_trabalhos', function (Blueprint $table) {
            $table->id();

            $table->string('numero');

            $table->date('data');

            $table->foreignId('cliente_id')
                ->constrained('entidades')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->text('descricao')->nullable();

            $table->enum('estado', [
                'pendente',
                'em_curso',
                'concluida',
            ])->default('pendente');

            $table->text('observacoes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordem_trabalhos');
    }
};
