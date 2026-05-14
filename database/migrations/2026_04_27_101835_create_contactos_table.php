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
        Schema::create('contactos', function (Blueprint $table) {
            $table->id();

            $table->integer('numero');
            $table->foreignId('entidade_id')->constrained()->cascadeOnDelete();

            $table->string('nome');
            $table->string('apelido')->nullable();

            $table->string('funcao')->nullable();

            $table->string('telefone')->nullable();
            $table->string('telemovel')->nullable();
            $table->string('email')->nullable();

            $table->boolean('rgpd')->default(false);
            $table->text('observacoes')->nullable();

            $table->boolean('ativo')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
