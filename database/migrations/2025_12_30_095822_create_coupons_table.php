<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouponsTable extends Migration
{
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            $table->string('coupon_name')->unique();

            $table->string('discount_type');
            $table->decimal('coupon_discount', 10, 2);
            $table->decimal('maximum_discount_amount', 10, 2)->nullable();

            $table->boolean('allow_free_shipping')->default(false);

            $table->dateTime('start_date')->nullable();
            $table->dateTime('coupon_validity')->nullable();

            $table->boolean('status')->default(true);

            $table->json('products')->nullable();
            $table->json('categories')->nullable();
            $table->json('users')->nullable();

            $table->decimal('minimum_spend', 10, 2)->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('coupon_count')->nullable();
            $table->integer('used_count')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('coupons');
    }
}
