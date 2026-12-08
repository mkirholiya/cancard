<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Customer communications & notes (single table, split by `type`):
 *  - type = 'communication' (Spire recordType MAIL) or 'note' (Spire recordType NOTE)
 *  - Spire-synced rows are keyed by `spire_communication_id`; manually added rows keep it NULL
 */
return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('customer_communications')) {
            return;
        }

        Schema::create('customer_communications', function (Blueprint $table) {
            $table->charset   = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('spire_communication_id')->nullable()->index();
            $table->string('type', 20)->index();
            $table->string('subject')->nullable();
            $table->longText('body')->nullable();
            $table->string('sent_by')->nullable();
            $table->json('recipients')->nullable();
            $table->string('email_id')->nullable();
            $table->json('meta')->nullable();
            $table->dateTime('communicated_at')->nullable()->index();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'type']);
            $table->unique(['user_id', 'type', 'spire_communication_id'], 'cust_comm_user_type_spire_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('customer_communications');
    }
};
