<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditApprovalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('credit_approvals', function (Blueprint $table) {
            $table->id();
            // One user can have only a single credit approvals row
            $table->unsignedBigInteger('user_id')->unique();
            $table->unsignedBigInteger('order_id')->nullable()->index();
            $table->string('company_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('title')->nullable();
            $table->text('billing_address')->nullable();
            $table->string('role')->nullable();
            $table->enum('status', ['none', 'pending', 'approved', 'rejected', 'revoked'])->default('none');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('credit_revoked_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('credit_approvals');
    }
}
