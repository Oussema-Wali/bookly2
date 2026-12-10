<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('availabilities', function (Blueprint $table) {
            $table->dropColumn('date');
            $table->unsignedTinyInteger('day_of_week');
            $table->unique(['provider_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::table('availabilities', function (Blueprint $table) {
            $table->dropUnique(['provider_id', 'day_of_week']);
            $table->dropColumn('day_of_week');
            $table->date('date');
        });
    }
};