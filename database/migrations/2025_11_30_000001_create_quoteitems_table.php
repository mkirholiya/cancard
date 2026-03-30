<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuoteitemsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('quoteitems')) {
            return;
        }

        Schema::create('quoteitems', function (Blueprint $table) {
            $table->id();
            $table->string('quoteid')->index();
            $table->unsignedBigInteger('productid');
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedBigInteger('optionid')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quoteitems');
    }
}
