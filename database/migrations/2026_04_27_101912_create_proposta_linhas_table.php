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
        Schema::create('proposta_linhas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proposta_id')->constrained()->cascadeOnDelete();
            $table->foreignId('artigo_id')->constrained();

            $table->foreignId('fornecedor_id')->nullable()->constrained('entidades');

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
        Schema::dropIfExists('proposta_linhas');
    }
};
