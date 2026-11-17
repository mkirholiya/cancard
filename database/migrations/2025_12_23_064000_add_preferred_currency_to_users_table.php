<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPreferredCurrencyToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('currency', 20)->nullable()->after('email_verified_at');
            $table->index('currency');
            $table->boolean('must_reset_password')->default(false)->after('temporary_password_expires_at')->comment('Force password reset on first login for admin-created customers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['currency']);
            $table->dropColumn('currency');
            $table->dropColumn('must_reset_password');
        });
    }
}
