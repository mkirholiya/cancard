<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('applicationname');
            $table->string('slug')->unique();
            $table->text('applicationinfo')->nullable();
            $table->string('banner')->nullable();
            $table->string('banneralttext')->nullable();
            $table->text('description')->nullable();
            $table->string('metatitle')->nullable();
            $table->string('metakeywords')->nullable();
            $table->text('metadescription')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('applications');
    }
}
