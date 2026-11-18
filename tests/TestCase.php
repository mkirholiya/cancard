<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\MySqlGrammar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Fluent;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUpTraits()
    {
        $uses = array_flip(class_uses_recursive(static::class));

        if (isset($uses[RefreshDatabase::class])) {
            if (! RefreshDatabaseState::$migrated) {
                $connection = DB::connection();
                if ($connection->getDriverName() === 'mysql') {
                    $connection->setSchemaGrammar(new class extends MySqlGrammar {
                        protected function modifyAfter(Blueprint $blueprint, Fluent $command)
                        {
                            return $blueprint->creating() ? '' : parent::modifyAfter($blueprint, $command);
                        }

                        public function compileEnableForeignKeyConstraints()
                        {
                            return 'SET FOREIGN_KEY_CHECKS=0;';
                        }
                    });
                    DB::statement('SET FOREIGN_KEY_CHECKS=0');
                }

                $this->artisan('migrate:fresh', $this->migrateFreshUsing());
                $this->app[Kernel::class]->setArtisan(null);
                RefreshDatabaseState::$migrated = true;

                if ($connection->getDriverName() === 'mysql') {
                    $connection->useDefaultSchemaGrammar();
                    DB::statement('SET FOREIGN_KEY_CHECKS=1');
                    $this->prepareTestingSchema();
                }
            }

            if (DB::connection()->getDriverName() === 'mysql') {
                foreach (['countries', 'provinces', 'applications'] as $table) {
                    if (Schema::hasTable($table)) {
                        DB::statement("ALTER TABLE `{$table}` AUTO_INCREMENT = 1");
                    }
                }
            }
        }

        return parent::setUpTraits();
    }

    protected function prepareTestingSchema(): void
    {
        if (! Schema::hasTable('customerprice')) {
            Schema::create('customerprice', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('productid')->nullable();
                $table->unsignedBigInteger('customerid')->nullable();
                $table->string('price')->nullable();
                $table->string('discountprice')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                foreach ([
                    'hideprice',
                    'productimagealttext',
                    'metatitle',
                    'metakeywords',
                    'metadescription',
                    'sourcelink',
                    'englishbrochure',
                    'frenchbrochure',
                ] as $column) {
                    if (! Schema::hasColumn('products', $column)) {
                        $table->text($column)->nullable();
                    }
                }
                if (! Schema::hasColumn('products', 'istopproduct')) {
                    $table->boolean('istopproduct')->default(false);
                }
            });
            DB::statement('ALTER TABLE `products` MODIFY `longdescription` TEXT NULL');
        }

        if (Schema::hasTable('cart')) {
            Schema::table('cart', function (Blueprint $table) {
                if (! Schema::hasColumn('cart', 'userid')) {
                    $table->unsignedBigInteger('userid')->nullable();
                }
                if (! Schema::hasColumn('cart', 'qty')) {
                    $table->integer('qty')->default(1);
                }
                if (! Schema::hasColumn('cart', 'sessionid')) {
                    $table->string('sessionid')->nullable();
                }
                if (! Schema::hasColumn('cart', 'optionid')) {
                    $table->unsignedBigInteger('optionid')->nullable();
                }
                if (! Schema::hasColumn('cart', 'accessories_json')) {
                    $table->text('accessories_json')->nullable();
                }
            });
            if (Schema::hasColumn('cart', 'session_id')) {
                DB::statement('ALTER TABLE `cart` MODIFY `session_id` VARCHAR(255) NULL');
            }
        }

        if (Schema::hasTable('quoteitems')) {
            Schema::table('quoteitems', function (Blueprint $table) {
                if (! Schema::hasColumn('quoteitems', 'userid')) {
                    $table->unsignedBigInteger('userid')->nullable();
                }
            });
            if (Schema::hasColumn('quoteitems', 'quoteid')) {
                DB::statement('ALTER TABLE `quoteitems` MODIFY `quoteid` VARCHAR(255) NULL');
            }
        }

        if (Schema::hasTable('pickup_outlets') && Schema::hasColumn('pickup_outlets', 'status')) {
            DB::statement("ALTER TABLE `pickup_outlets` MODIFY `status` VARCHAR(20) NOT NULL DEFAULT '1'");
        }
    }
}
