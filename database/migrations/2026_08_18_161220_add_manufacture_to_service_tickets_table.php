<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddManufactureToServiceTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('service_tickets', 'manufacture')) {
            Schema::table('service_tickets', function (Blueprint $table) {
                $table->string('manufacture')->nullable()->after('equipment');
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
        if (Schema::hasColumn('service_tickets', 'manufacture')) {
            Schema::table('service_tickets', function (Blueprint $table) {
                $table->dropColumn('manufacture');
            });
        }
    }
}
