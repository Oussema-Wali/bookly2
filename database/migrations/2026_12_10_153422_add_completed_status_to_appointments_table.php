<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE appointments
            MODIFY COLUMN status
            ENUM('PENDING', 'CONFIRMED', 'CANCELLED', 'COMPLETED')
            NOT NULL DEFAULT 'PENDING'
        ");
    }

    public function down(): void
    {
        DB::table('appointments')
            ->where('status', 'COMPLETED')
            ->update(['status' => 'CONFIRMED']);

        DB::statement("
            ALTER TABLE appointments
            MODIFY COLUMN status
            ENUM('PENDING', 'CONFIRMED', 'CANCELLED')
            NOT NULL DEFAULT 'PENDING'
        ");
    }
};