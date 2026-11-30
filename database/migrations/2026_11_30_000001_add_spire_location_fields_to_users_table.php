<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSpireLocationFieldsToUsersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'city')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('city')->nullable();
            });
        }

        if (!Schema::hasColumn('users', 'province')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('province')->nullable();
            });
        }
    }

    public function down()
    {
        // These legacy columns may predate this migration in deployed databases.
    }
}
