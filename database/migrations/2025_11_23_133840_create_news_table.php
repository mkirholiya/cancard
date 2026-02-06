<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
             $table->foreignId('category_id')
                  ->constrained('blog_categories')
                  ->onDelete('cascade');
            $table->string('title')->nullable()->default('');
            $table->string('slug')->nullable()->default('');
            $table->text('description')->nullable()->default('');
            $table->string('bannerimage')->nullable()->default('');
            $table->text('bannerimagealttext')->nullable()->default('');
            $table->tinyInteger('status')->default(1);
            $table->string('metatitle')->nullable()->default('');
            $table->text('metakeywords')->nullable()->default('');
            $table->text('metadescription')->nullable()->default('');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('news');
    }
}
