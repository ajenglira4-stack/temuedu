<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// One-time import of the data from temuedu.sql (INSERT IGNORE: existing rows are kept).
return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::unprepared(file_get_contents(database_path('legacy-data.sql')));
    }

    public function down(): void
    {
    }
};
