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
        Schema::create('arquivo_documentos', function (Blueprint $table) {
            $table->id();

            $table->string('nome');
            $table->foreignId('entidade_id')->nullable()->constrained('entidades')->nullOnDelete();

            $table->string('ficheiro');
            $table->string('nome_original');
            $table->string('mime')->nullable();
            $table->integer('tamanho')->nullable();

            $table->text('observacoes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arquivo_documentos');
    }
};
