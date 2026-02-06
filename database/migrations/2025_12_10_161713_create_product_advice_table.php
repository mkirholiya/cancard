<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductAdviceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_advice', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('phone_number', 20);
            $table->string('company_name', 255);
            $table->string('business_name', 255);
            $table->string('message', 500);
            $table->string('email');
            $table->string('image', 500)->nullable();
            $table->enum('status', ['pending', 'completed', 'rejected'])->default('pending');
            $table->string('product_url', 500)->nullable();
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
        Schema::dropIfExists('product_advice');
    }
}
