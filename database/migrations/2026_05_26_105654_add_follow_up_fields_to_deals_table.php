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
        Schema::table('deals', function (Blueprint $table) {
            $table->timestamp('follow_up_next_at')->nullable()->after('proposal_sent_at');
            $table->boolean('follow_up_active')->default(false)->after('follow_up_next_at');
            $table->integer('follow_up_email_index')->default(0)->after('follow_up_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            //
        });
    }
};
