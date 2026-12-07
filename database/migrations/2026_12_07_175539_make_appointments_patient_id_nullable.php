<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE appointments MODIFY patient_id CHAR(36) NULL');
        }
        // SQLite (tests) recreates the table from the base migration, which is already nullable.
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE appointments MODIFY patient_id CHAR(36) NOT NULL');
        }
    }
};
