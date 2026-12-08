<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Spire stores emails (email/messages) and notes (crm/notes) in separate tables,
 * so their numeric IDs can overlap (and an email can be linked to multiple customers).
 * Replace the single-column unique index on `spire_communication_id` with a composite
 * unique index on `(user_id, type, spire_communication_id)`.
 * Manual rows keep `spire_communication_id = NULL`, which MySQL allows multiple times.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('customer_communications')) {
            return;
        }

        $indexes = collect(DB::select('SHOW INDEX FROM `customer_communications`'))
            ->pluck('Key_name')
            ->unique()
            ->all();

        Schema::table('customer_communications', function (Blueprint $table) use ($indexes) {
            if (in_array('customer_communications_spire_communication_id_unique', $indexes, true)) {
                $table->dropUnique('customer_communications_spire_communication_id_unique');
            }
            if (!in_array('customer_communications_spire_communication_id_index', $indexes, true)) {
                $table->index('spire_communication_id');
            }
            if (!in_array('cust_comm_user_type_spire_unique', $indexes, true)) {
                $table->unique(['user_id', 'type', 'spire_communication_id'], 'cust_comm_user_type_spire_unique');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('customer_communications')) {
            return;
        }

        $indexes = collect(DB::select('SHOW INDEX FROM `customer_communications`'))
            ->pluck('Key_name')
            ->unique()
            ->all();

        Schema::table('customer_communications', function (Blueprint $table) use ($indexes) {
            if (in_array('cust_comm_user_type_spire_unique', $indexes, true)) {
                $table->dropUnique('cust_comm_user_type_spire_unique');
            }
        });
    }
};
