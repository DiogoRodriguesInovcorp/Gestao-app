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
        Schema::create('encomenda_fornecedors', function (Blueprint $table) {
            $table->id();

            $table->integer('numero');
            $table->date('data');

            $table->foreignId('fornecedor_id')
                ->constrained('entidades')
                ->cascadeOnDelete();

            $table->foreignId('encomenda_id')
                ->nullable()
                ->constrained('encomendas')
                ->nullOnDelete();

            $table->enum('estado', ['rascunho', 'fechado'])->default('rascunho');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encomenda_fornecedors');
    }
};
