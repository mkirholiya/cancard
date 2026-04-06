<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccessoriesJsonToQuoteitemsTable extends Migration
{
    public function up()
    {
        Schema::table('quoteitems', function (Blueprint $table) {
            if (!Schema::hasColumn('quoteitems', 'accessories_json')) {
                $table->text('accessories_json')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('quoteitems', function (Blueprint $table) {
            if (Schema::hasColumn('quoteitems', 'accessories_json')) {
                $table->dropColumn('accessories_json');
            }
        });
    }
}
