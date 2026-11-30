<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id')->nullable();
            $table->string('customerno')->nullable();
            $table->string('customertype')->nullable();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('posttitle')->nullable();
            $table->string('phoneno')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('segment')->nullable();
            $table->text('target_product')->nullable();
            $table->text('plan_notes')->nullable();
            $table->text('products_sold')->nullable();
            $table->string('spire_salesperson')->nullable();
            $table->string('salesperson_code', 50)->nullable()->index();
            $table->date('spire_last_invoice')->nullable();
            $table->boolean('terms_check')->nullable();
            $table->boolean('marketing_check')->nullable();
            $table->string('username')->nullable()->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->string('password');
            $table->timestamp('temporary_password_expires_at')->nullable();
            $table->rememberToken();
            $table->foreignId('current_team_id')->nullable();
            $table->text('profile_photo_path')->nullable();
            $table->string('industry_type')->nullable();
            $table->string('account_type')->nullable();
            $table->tinyInteger('status')->default(2)->comment('2: pending, 1: active, 0: inactive');
            $table->tinyInteger('actionstatus')->nullable()->default(1);
            $table->enum('is_credit_approve', ['none', 'pending', 'approved', 'revoked', 'rejected'])->default('none')->comment('Credit approval status for Purchase Order payment');
            $table->timestamp('credit_revoked_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
