<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGroupNameToSettingsTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('settings') || Schema::hasColumn('settings', 'group_name')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->string('group_name', 64)->default('general');
        });
    }

    public function down()
    {
        if (! Schema::hasTable('settings') || ! Schema::hasColumn('settings', 'group_name')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('group_name');
        });
    }
}
