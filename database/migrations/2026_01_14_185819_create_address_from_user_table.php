<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateAddressFromUserTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        /*
        |--------------------------------------------------------------------------
        | OPTIONAL: Create addresses table (use only if table does not exist)
        |--------------------------------------------------------------------------
        |
        | Uncomment this block if you are creating the addresses table fresh.
        |
        */
        /*
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('address1');
            $table->string('address2')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('country')->nullable();
            $table->enum('address_type', ['billing', 'shipping']);
            $table->boolean('set_default')->default(false);
            $table->boolean('migrated_from_users')->default(false);
            $table->timestamps();
        });
        */

        /*
        |--------------------------------------------------------------------------
        | OPTIONAL: Drop addresses table completely
        |--------------------------------------------------------------------------
        |
        | Uncomment ONLY if the table was created in this migration.
        |
        */
        // Schema::dropIfExists('addresses');

        /*
        |--------------------------------------------------------------------------
        | Ensure required columns exist (safe for existing table)
        |--------------------------------------------------------------------------
        */
        Schema::table('addresses', function (Blueprint $table) {

            if (!Schema::hasColumn('addresses', 'firstname')) {
                $table->string('firstname')->nullable()->after('user_id');
            }

            if (!Schema::hasColumn('addresses', 'lastname')) {
                $table->string('lastname')->nullable()->after('firstname');
            }

            if (!Schema::hasColumn('addresses', 'address_type')) {
                $table->enum('address_type', ['billing', 'shipping'])
                      ->default('billing')
                      ->after('country');
            }

            if (!Schema::hasColumn('addresses', 'migrated_from_users')) {
                $table->boolean('migrated_from_users')
                      ->default(false)
                      ->after('address_type');
            }
        });

        $this->migrateAddresses();
    }

    private function migrateAddresses()
    {
        $users = DB::table('users')->get();

        foreach ($users as $user) {

            /*
            |--------------------------------------------------------------------------
            | BILLING ADDRESS
            |--------------------------------------------------------------------------
            | Always create billing when billing data exists
            */
            if ($user->bill_firstname || $user->bill_address1) {

                DB::table('addresses')->insert([
                    'user_id'             => $user->id,
                    'firstname'           => isset($user->bill_firstname) ? $user->bill_firstname : '',
                    'lastname'            => isset($user->bill_lastname) ? $user->bill_lastname : '',
                    'address1'            => isset($user->bill_address1) ? $user->bill_address1 : '',
                    'address2'            => isset($user->bill_address2) ? $user->bill_address2 : '',
                    'city'                => isset($user->bill_city) ? $user->bill_city : '',
                    'province'            => isset($user->bill_state) ? $user->bill_state : '',
                    'zipcode'             => isset($user->bill_zipcode) ? $user->bill_zipcode : '',
                    'country'             => isset($user->bill_country) ? $user->bill_country : '',
                    'address_type'        => 'billing',
                    'set_default'         => true,
                    'migrated_from_users' => true,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | SHIPPING ADDRESS
            |--------------------------------------------------------------------------
            | Rule:
            | - If corporateaddress exists → copy billing as shipping
            | - Otherwise → use shipping fields
            */

            // Corporate users do not have same_as_billing
            // Presence of corporateaddress means billing == shipping
            $isCorporateUser = !empty($user->corporateaddress);

            if ($user->ship_firstname || $user->ship_address1 || $isCorporateUser) {

                // Corporate shipping: clone billing
                if ($isCorporateUser) {

                    $billing = DB::table('addresses')
                        ->where('user_id', $user->id)
                        ->where('address_type', 'billing')
                        ->first();

                    if ($billing) {
                        DB::table('addresses')->insert([
                            'user_id'             => $user->id,
                            'firstname'           => isset($billing->firstname) ? $billing->firstname : '',
                            'lastname'            => isset($billing->lastname) ? $billing->lastname : '',
                            'address1'            => isset($billing->address1) ? $billing->address1 : '',
                            'address2'            => isset($billing->address2) ? $billing->address2 : '',
                            'city'                => isset($billing->city) ? $billing->city : '',
                            'province'            => isset($billing->province) ? $billing->province : '',
                            'zipcode'             => isset($billing->zipcode) ? $billing->zipcode : '',
                            'country'             => isset($billing->country) ? $billing->country : '',
                            'address_type'        => 'shipping',
                            'set_default'         => true,
                            'migrated_from_users' => true,
                            'created_at'          => now(),
                            'updated_at'          => now(),
                        ]);
                    }

                // Normal shipping: use shipping fields
                } else {

                    DB::table('addresses')->insert([
                        'user_id'             => $user->id,
                        'firstname'           => isset($user->ship_firstname) ? $user->ship_firstname : '',
                        'lastname'            => isset($user->ship_lastname) ? $user->ship_lastname : '',
                        'address1'            => isset($user->ship_address1) ? $user->ship_address1 : '',
                        'address2'            => isset($user->ship_address2) ? $user->ship_address2 : '',
                        'city'                => isset($user->ship_city) ? $user->ship_city : '',
                        'province'            => isset($user->ship_state) ? $user->ship_state : '',
                        'zipcode'             => isset($user->ship_zipcode) ? $user->ship_zipcode : '',
                        'country'             => isset($user->ship_country) ? $user->ship_country : '',
                        'address_type'        => 'shipping',
                        'set_default'         => (int) $user->ship_status === 1,
                        'migrated_from_users' => true,
                        'created_at'          => now(),
                        'updated_at'          => now(),
                    ]);
                }
            }
        }
    }

    public function down()
    {
        /*
        |--------------------------------------------------------------------------
        | Rollback only what this migration created
        |--------------------------------------------------------------------------
        */

        DB::table('addresses')
            ->where('migrated_from_users', true)
            ->delete();

        Schema::table('addresses', function (Blueprint $table) {

            if (Schema::hasColumn('addresses', 'migrated_from_users')) {
                $table->dropColumn('migrated_from_users');
            }

            if (Schema::hasColumn('addresses', 'address_type')) {
                $table->dropColumn('address_type');
            }

            if (Schema::hasColumn('addresses', 'firstname')) {
                $table->dropColumn('firstname');
            }

            if (Schema::hasColumn('addresses', 'lastname')) {
                $table->dropColumn('lastname');
            }
        });
    }
}
