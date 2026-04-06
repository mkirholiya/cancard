<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddTitleToSettingsTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('settings') || Schema::hasColumn('settings', 'title')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->string('title', 255)->nullable()->after('key');
        });

        DB::table('settings')->orderBy('id')->select('id', 'key')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                $title = ucwords(str_replace('_', ' ', (string) $row->key));
                DB::table('settings')->where('id', $row->id)->update(['title' => $title]);
            }
        });
    }

    public function down()
    {
        if (! Schema::hasTable('settings') || ! Schema::hasColumn('settings', 'title')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
}
