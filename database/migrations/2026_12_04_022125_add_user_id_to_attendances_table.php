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
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('event_id')
                ->constrained()
                ->nullOnDelete();
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'committee_id']);
            $table->foreignId('committee_id')->nullable()->change();
            $table->unique(['event_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'user_id']);
            $table->dropConstrainedForeignId('user_id');
            $table->foreignId('committee_id')->nullable(false)->change();
            $table->unique(['event_id', 'committee_id']);
        });
    }
};
