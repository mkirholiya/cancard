<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductAccessoriesCartOrderColumns extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('product_accessory_groups')) {
        Schema::create('product_accessory_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('name', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->index(['product_id', 'sort_order'], 'p_acc_grp_prod_sort');
        });

        Schema::create('product_accessory_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_accessory_group_id');
            $table->string('item_name', 255);
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedBigInteger('product_gallery_id')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('product_accessory_group_id', 'p_acc_items_group_fk')
                ->references('id')->on('product_accessory_groups')->onDelete('cascade');
            $table->foreign('product_gallery_id', 'p_acc_items_gallery_fk')
                ->references('id')->on('productgalleries')->onDelete('set null');
            $table->index(['product_accessory_group_id', 'sort_order'], 'p_acc_items_grp_sort');
        });
        }

        if (Schema::hasTable('cart') && !Schema::hasColumn('cart', 'accessories_json')) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('SET SESSION sql_mode = ""');
            }
            DB::statement('ALTER TABLE `cart` ADD `accessories_json` TEXT NULL');
        }

        if (Schema::hasTable('order_items') && !Schema::hasColumn('order_items', 'accessories_json')) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('SET SESSION sql_mode = ""');
            }
            DB::statement('ALTER TABLE `order_items` ADD `accessories_json` TEXT NULL');
        }
    }

    public function down()
    {
        if (Schema::hasTable('cart') && Schema::hasColumn('cart', 'accessories_json')) {
            DB::statement('ALTER TABLE `cart` DROP COLUMN `accessories_json`');
        }

        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'accessories_json')) {
            DB::statement('ALTER TABLE `order_items` DROP COLUMN `accessories_json`');
        }

        Schema::dropIfExists('product_accessory_items');
        Schema::dropIfExists('product_accessory_groups');
    }
}
