<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('services')) {
            return;
        }

        $q = DB::table('services')->where('slug', 'reputation-management');
        if (Schema::hasColumn('services', 'route')) {
            $q->update(['route' => 'services/reputation-management', 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('services') || !Schema::hasColumn('services', 'route')) {
            return;
        }

        DB::table('services')
            ->where('slug', 'reputation-management')
            ->update(['route' => 'services/quality-assurance', 'updated_at' => now()]);
    }
};
