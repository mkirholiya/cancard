<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductUnitMultiplierQtyDiscountBackorder extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'unit_multiplier')) {
                $table->decimal('unit_multiplier', 14, 4)->default(1)->after('stock_quantity');
            }
            if (!Schema::hasColumn('products', 'qty_discount_tiers')) {
                $table->json('qty_discount_tiers')->nullable()->after('unit_multiplier');
            }
            if (!Schema::hasColumn('products', 'allow_backorders')) {
                $table->boolean('allow_backorders')->default(true)->after('qty_discount_tiers');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'qty_discount_percent')) {
                $table->decimal('qty_discount_percent', 5, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('order_items', 'unit_price_before_qty_discount')) {
                $table->decimal('unit_price_before_qty_discount', 12, 2)->nullable()->after('qty_discount_percent');
            }
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'unit_price_before_qty_discount')) {
                $table->dropColumn('unit_price_before_qty_discount');
            }
            if (Schema::hasColumn('order_items', 'qty_discount_percent')) {
                $table->dropColumn('qty_discount_percent');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'allow_backorders')) {
                $table->dropColumn('allow_backorders');
            }
            if (Schema::hasColumn('products', 'qty_discount_tiers')) {
                $table->dropColumn('qty_discount_tiers');
            }
            if (Schema::hasColumn('products', 'unit_multiplier')) {
                $table->dropColumn('unit_multiplier');
            }
        });
    }
}
