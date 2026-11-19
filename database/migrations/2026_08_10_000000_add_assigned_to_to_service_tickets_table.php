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
        Schema::table('service_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('service_tickets', 'assigned_to')) {
                $table->unsignedBigInteger('assigned_to')->nullable()->after('status')->index();
                $table->foreign('assigned_to')->references('id')->on('admins')->onDelete('set null');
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
            if (Schema::hasColumn('service_tickets', 'assigned_to')) {
                try {
                    $table->dropForeign(['assigned_to']);
                } catch (\Exception $e) {
                    // Foreign key might not exist
                }
                $table->dropColumn('assigned_to');
            }
        });
    }
}
