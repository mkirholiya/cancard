<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssignedToToServiceTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('service_tickets', 'assigned_to')) {
            Schema::table('service_tickets', function (Blueprint $table) {
                $table->unsignedInteger('assigned_to')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('service_tickets', 'assigned_to')) {
            Schema::table('service_tickets', function (Blueprint $table) {
                $table->dropColumn('assigned_to');
            });
        }
    }
}
