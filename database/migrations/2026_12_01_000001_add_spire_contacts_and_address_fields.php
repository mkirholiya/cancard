<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Spire contacts / addresses import:
 *  - extends `addresses` with Spire link + contact columns
 *  - creates `customer_contacts` (name, phone, cell, fax, email, contact type)
 */
return new class extends Migration
{
    public function up()
    {
        // Spire data can contain accented characters (e.g. Québec); the legacy table is latin1.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `addresses` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }

        Schema::table('addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('addresses', 'company_name')) {
                $table->string('company_name')->nullable()->after('lastname');
            }
            if (!Schema::hasColumn('addresses', 'phone')) {
                $table->string('phone', 50)->nullable();
            }
            if (!Schema::hasColumn('addresses', 'fax')) {
                $table->string('fax', 50)->nullable();
            }
            if (!Schema::hasColumn('addresses', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('addresses', 'ship_id')) {
                $table->string('ship_id', 100)->nullable();
            }
            if (!Schema::hasColumn('addresses', 'spire_address_id')) {
                $table->unsignedBigInteger('spire_address_id')->nullable()->unique();
            }
        });

        if (!Schema::hasTable('customer_contacts')) {
            Schema::create('customer_contacts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('address_id')->nullable()->index();
                $table->unsignedBigInteger('spire_contact_id')->nullable()->unique();
                $table->unsignedBigInteger('spire_address_id')->nullable()->index();
                $table->string('address_type', 20)->nullable();
                $table->string('ship_id', 100)->nullable();
                $table->string('name')->nullable();
                $table->string('contact_type', 100)->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('cell', 50)->nullable();
                $table->string('fax', 50)->nullable();
                $table->string('email')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('customer_contacts');

        Schema::table('addresses', function (Blueprint $table) {
            if (Schema::hasColumn('addresses', 'spire_address_id')) {
                $table->dropUnique(['spire_address_id']);
            }
        });

        Schema::table('addresses', function (Blueprint $table) {
            foreach (['company_name', 'phone', 'fax', 'email', 'ship_id', 'spire_address_id'] as $column) {
                if (Schema::hasColumn('addresses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
