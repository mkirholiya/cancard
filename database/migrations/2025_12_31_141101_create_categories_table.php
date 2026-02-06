<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('shortdescription')->nullable();
            $table->string('categoryimage')->nullable();
            $table->string('banner')->nullable();
            $table->string('categoryimagealttext')->nullable();
            $table->string('banneralttext')->nullable();
            $table->unsignedBigInteger('parentid')->nullable();
            $table->text('applications')->nullable();
            $table->integer('sortorder')->default(0);
            $table->string('metatitle')->nullable();
            $table->string('metakeywords')->nullable();
            $table->text('metadescription')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('parentid')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
