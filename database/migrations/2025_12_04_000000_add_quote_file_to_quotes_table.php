<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuoteFileToQuotesTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('quotes')) {
            return;
        }

        if (! Schema::hasColumn('quotes', 'quote_file')) {
            Schema::table('quotes', function (Blueprint $table) {
                $table->string('quote_file')->nullable();
            });
        }
        if (! Schema::hasColumn('quotes', 'phone')) {
            Schema::table('quotes', function (Blueprint $table) {
                $table->string('phone')->nullable();
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('quotes')) {
            return;
        }

        Schema::table('quotes', function (Blueprint $table) {
            if (Schema::hasColumn('quotes', 'quote_file')) {
                $table->dropColumn('quote_file');
            }
            if (Schema::hasColumn('quotes', 'phone')) {
                $table->dropColumn('phone');
            }
        });
    }
}
