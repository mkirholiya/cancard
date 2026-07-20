<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MakeServiceTicketFilePathsText extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE service_tickets MODIFY file_path TEXT NULL');
        DB::statement('ALTER TABLE service_ticket_responses MODIFY file_path TEXT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE service_tickets MODIFY file_path VARCHAR(255) NULL');
        DB::statement('ALTER TABLE service_ticket_responses MODIFY file_path VARCHAR(255) NULL');
    }
}
