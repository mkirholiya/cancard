<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSelectionTypeToProductAccessoryGroups extends Migration
{
    public function up()
    {
        Schema::table('product_accessory_groups', function (Blueprint $table) {
            $table->string('selection_type', 20)->default('single')->after('name');
        });
    }

    public function down()
    {
        Schema::table('product_accessory_groups', function (Blueprint $table) {
            $table->dropColumn('selection_type');
        });
    }
}
