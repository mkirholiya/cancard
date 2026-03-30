<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsDefaultToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (! Schema::hasTable('settings') || Schema::hasColumn('settings', 'is_default')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('is_default')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (! Schema::hasTable('settings') || ! Schema::hasColumn('settings', 'is_default')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('is_default');
        });
    }
}
