<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GalleryAccessoryTagsAndPriority extends Migration
{
    public function up()
    {
        if (Schema::hasTable('productgalleries') && !Schema::hasColumn('productgalleries', 'accessory_tags')) {
            Schema::table('productgalleries', function (Blueprint $table) {
                $table->json('accessory_tags')->nullable()->after('imagename');
            });
        }

        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'accessory_gallery_priority')) {
            Schema::table('products', function (Blueprint $table) {
                $table->json('accessory_gallery_priority')->nullable()->after('manual_json_ld');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('productgalleries') && Schema::hasColumn('productgalleries', 'accessory_tags')) {
            Schema::table('productgalleries', function (Blueprint $table) {
                $table->dropColumn('accessory_tags');
            });
        }

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'accessory_gallery_priority')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('accessory_gallery_priority');
            });
        }
    }
}
