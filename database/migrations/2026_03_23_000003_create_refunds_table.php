<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefundsTable extends Migration
{
    public function up()
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->string('stripe_refund_id')->nullable()->index();
            $table->decimal('amount', 10, 2);
            $table->string('type')->default('full'); // full, partial, offline
            $table->string('status')->default('pending'); // pending, succeeded, failed
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable(); // admin_id
            $table->timestamp('processed_at')->nullable();
            $table->text('stripe_response')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('refunds');
    }
}
