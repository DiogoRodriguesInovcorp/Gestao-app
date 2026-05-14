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
        Schema::create('encomenda_fornecedor_linhas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('encomenda_fornecedor_id')
                ->constrained('encomenda_fornecedors')
                ->cascadeOnDelete();

            $table->foreignId('artigo_id')
                ->constrained('artigos')
                ->cascadeOnDelete();

            $table->integer('quantidade')->default(1);
            $table->decimal('preco', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encomenda_fornecedor_linhas');
    }
};
