<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('anodizing', 50)->nullable()->after('weight_unit');
            $table->string('shape', 100)->nullable()->after('anodizing');
            $table->decimal('thickness', 5, 3)->nullable()->after('shape');
            $table->string('slot_option', 100)->nullable()->after('thickness');
            $table->integer('holes')->nullable()->after('slot_option');
            $table->string('scoring', 50)->nullable()->after('holes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'anodizing',
                'shape',
                'thickness',
                'slot_option',
                'holes',
                'scoring'
            ]);
        });
    }
}
