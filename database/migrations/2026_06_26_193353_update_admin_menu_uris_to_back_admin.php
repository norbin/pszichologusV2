<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('menus')
            ->where('uri', 'admin')
            ->update(['uri' => 'back_admin']);

        DB::table('menus')
            ->where('uri', '/admin')
            ->update(['uri' => '/back_admin']);

        DB::table('menus')
            ->where('uri', 'like', 'admin/%')
            ->update(['uri' => DB::raw("replace(uri, 'admin/', 'back_admin/')")]);

        DB::table('menus')
            ->where('uri', 'like', '/admin/%')
            ->update(['uri' => DB::raw("replace(uri, '/admin/', '/back_admin/')")]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('menus')
            ->where('uri', 'back_admin')
            ->update(['uri' => 'admin']);

        DB::table('menus')
            ->where('uri', '/back_admin')
            ->update(['uri' => '/admin']);

        DB::table('menus')
            ->where('uri', 'like', 'back_admin/%')
            ->update(['uri' => DB::raw("replace(uri, 'back_admin/', 'admin/')")]);

        DB::table('menus')
            ->where('uri', 'like', '/back_admin/%')
            ->update(['uri' => DB::raw("replace(uri, '/back_admin/', '/admin/')")]);
    }
};
