<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderPaymentTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('order_payment')) {
            return;
        }

        Schema::create('order_payment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('txn_id')->nullable();
            $table->string('txn_status')->nullable();
            $table->string('payment_intent_id')->nullable()->index();
            $table->string('stripe_status')->nullable();
            $table->string('stripe_payment_method')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('currency', 10)->default('USD');
            $table->text('response_string')->nullable();
            $table->timestamp('txn_datetime')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_payment');
    }
}
