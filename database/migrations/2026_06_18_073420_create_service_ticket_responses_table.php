<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceTicketResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_ticket_responses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_ticket_id')->index();
            $table->string('sender_type'); // 'user' or 'admin'
            $table->unsignedBigInteger('sender_id');
            $table->string('sender_name');
            $table->text('message');
            $table->string('file_path')->nullable();
            $table->timestamps();

            $table->foreign('service_ticket_id')->references('id')->on('service_tickets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_ticket_responses');
    }
}
