<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('attendance_code', 10)->nullable()->unique()->after('status');
            $table->boolean('is_active')->default(true)->after('attendance_code');
        });

        $events = DB::table('events')->whereNull('attendance_code')->get();

        foreach ($events as $event) {
            do {
                $code = Str::upper(Str::random(8));
            } while (DB::table('events')->where('attendance_code', $code)->exists());

            DB::table('events')->where('id', $event->id)->update(['attendance_code' => $code]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropUnique(['attendance_code']);
            $table->dropColumn(['attendance_code', 'is_active']);
        });
    }
};
