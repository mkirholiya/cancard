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
            $table->uuid('id')->primary();
            $table->string('ticket_number')->unique();
            $table->unsignedBigInteger('service_user_id')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('customer_no')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('contact_name');
            $table->string('phone')->nullable();
            $table->boolean('phone_updates')->default(false);
            $table->string('email');
            $table->string('company_name')->nullable();
            $table->text('service_address')->nullable();
            $table->text('location')->nullable();
            $table->text('ship_to')->nullable();
            $table->string('tracking_no')->nullable();
            $table->string('tracking_company')->nullable();
            $table->string('product_name');
            $table->string('manufacture')->nullable();
            $table->string('serial_number');
            $table->string('po_no')->nullable();
            $table->string('work_order_no')->nullable();
            $table->string('case_no')->nullable();
            $table->string('subject')->nullable();
            $table->text('description')->nullable();
            $table->text('file_path')->nullable();
            $table->string('status')->default('Open');
            $table->string('access_token', 64)->nullable()->unique();
            $table->unsignedBigInteger('assigned_to')->nullable()->index();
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
