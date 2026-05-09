<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('master_items', function (Blueprint $table) {
            // Kita gunakan check hasColumn agar tidak error jika kolom sudah ada
            if (!Schema::hasColumn('master_items', 'foto')) {
                $table->longText('foto')->nullable()->after('nama');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('master_items', function (Blueprint $table) {
            if (Schema::hasColumn('master_items', 'foto')) {
                $table->dropColumn('foto');
            }
        });
    }
};