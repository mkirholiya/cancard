<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlogCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable()->default('');
            $table->string('slug')->nullable()->default('');
            $table->text('shortdescription')->nullable()->default('');
            $table->text('description')->nullable()->default('');
            $table->enum('status',['Active','Inactive'])->default('Active');
            $table->string('categoryimage')->nullable()->default('');
            $table->string('banner')->nullable()->default('');
            $table->string('categoryimagealttext')->nullable()->default('');
            $table->string('banneralttext')->nullable()->default('');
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
        Schema::dropIfExists('blog_categories');
    }
}
