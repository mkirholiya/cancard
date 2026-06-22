<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->unsignedBigInteger('service_user_id')->nullable()->index();
            $table->string('contact_name');
            $table->string('phone');
            $table->boolean('phone_updates')->default(false);
            $table->string('email');
            $table->string('company_name');
            $table->text('service_address');
            $table->string('subject');
            $table->text('description');
            $table->string('product_name');
            $table->string('serial_number');
            $table->string('file_path')->nullable();
            $table->string('status')->default('Open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_tickets');
    }
}
