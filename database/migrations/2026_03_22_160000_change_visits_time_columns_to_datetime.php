<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE visits MODIFY expected_time DATETIME NOT NULL');
        DB::statement('ALTER TABLE visits MODIFY expiry_time DATETIME NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE visits MODIFY expected_time TIMESTAMP NOT NULL');
        DB::statement('ALTER TABLE visits MODIFY expiry_time TIMESTAMP NULL');
    }
};
