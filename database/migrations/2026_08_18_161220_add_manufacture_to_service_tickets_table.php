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
        Schema::table('service_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('service_tickets', 'manufacture')) {
                $table->string('manufacture')->nullable()->after('product_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('service_tickets', 'manufacture')) {
                $table->dropColumn('manufacture');
            }
        });
    }
}
