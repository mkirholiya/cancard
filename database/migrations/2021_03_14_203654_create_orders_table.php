<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('division_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->string('payment_intent_id')->nullable()->index();
            $table->string('stripe_status')->nullable();
            $table->string('stripe_session_id')->nullable();
            $table->text('stripe_payment_link')->nullable();

            // Basic info
            $table->string('companyname')->nullable();
            $table->string('name')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();

            // Billing address
            $table->string('bfirstname')->nullable();
            $table->string('blastname')->nullable();
            $table->string('bstreetaddress1')->nullable();
            $table->string('bstreetaddress2')->nullable();
            $table->string('bcity')->nullable();
            $table->string('bpostcode')->nullable();
            $table->string('bcountry')->nullable();

            // Shipping address
            $table->string('sfirstname')->nullable();
            $table->string('slastname')->nullable();
            $table->string('sstreetaddress1')->nullable();
            $table->string('sstreetaddress2')->nullable();
            $table->string('scity')->nullable();
            $table->string('spostcode')->nullable();
            $table->string('scountry')->nullable();

            // Order details
            $table->string('orderno')->nullable();
            $table->integer('post_code')->nullable();
            $table->text('notes')->nullable();
            $table->text('ordernotes')->nullable();
            $table->string('purchaseno')->nullable();
            $table->string('purchasedoc')->nullable();
            $table->string('spier_order_number',255)->nullable();
            // Payment
            $table->string('payment_type');
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('currency');
            $table->string('delivery_method', 50)->default('shipping');
            $table->unsignedBigInteger('pickup_outlet_id')->nullable();

            // Amounts
            $table->double('subtotal')->nullable();
            $table->float('amount', 8, 2)->nullable();
            $table->double('totalamount')->nullable();
            $table->double('tax')->nullable();
            $table->double('shipping')->nullable();
            $table->json('shipping_details')->nullable();
            $table->double('discount')->nullable();
            $table->string('couponcode')->nullable();
            $table->double('discountamount')->nullable();

            // Order identifiers
            $table->string('order_number')->nullable();
            $table->string('invoice_no');

            // Dates (string format as given)
            $table->string('order_date');
            $table->string('order_month');
            $table->string('order_year');
            $table->string('confirmed_date')->nullable();
            $table->string('processing_date')->nullable();
            $table->string('picked_date')->nullable();
            $table->string('shipped_date')->nullable();
            $table->string('delivered_date')->nullable();
            $table->string('cancel_date')->nullable();
            $table->string('return_date')->nullable();
            $table->string('return_reason')->nullable();

            // Tracking & shipping
            $table->string('trackingno')->nullable();
            $table->string('trackingurl')->nullable();
            $table->text('trackingdetails')->nullable();
            $table->string('ship_via')->nullable();
            $table->string('fob')->nullable();
            $table->string('terms')->nullable();

            // Sales / logistics
            $table->string('sls_rep')->nullable();
            $table->string('um')->nullable();

            // Status flags
            $table->string('status');
            $table->boolean('is_new')->default(0);

            // Invoice
            $table->string('invoice_type')->nullable();
            $table->string('invoice_uploaded_file')->nullable();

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
        Schema::dropIfExists('orders');
    }
}
