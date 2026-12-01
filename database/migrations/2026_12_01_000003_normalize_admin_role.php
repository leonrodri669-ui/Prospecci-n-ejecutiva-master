<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('rol', 'administrador')
            ->update(['rol' => 'admin']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('rol', 'admin')
            ->update(['rol' => 'administrador']);
    }
};
