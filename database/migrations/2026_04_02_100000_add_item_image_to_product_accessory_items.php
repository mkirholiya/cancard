<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddItemImageToProductAccessoryItems extends Migration
{
    public function up()
    {
        if (Schema::hasTable('product_accessory_items') && !Schema::hasColumn('product_accessory_items', 'item_image')) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('SET SESSION sql_mode = ""');
            }
            DB::statement('ALTER TABLE `product_accessory_items` ADD `item_image` VARCHAR(255) NULL');
        }
    }

    public function down()
    {
        if (Schema::hasTable('product_accessory_items') && Schema::hasColumn('product_accessory_items', 'item_image')) {
            DB::statement('ALTER TABLE `product_accessory_items` DROP COLUMN `item_image`');
        }
    }
}
