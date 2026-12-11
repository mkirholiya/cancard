<?php

namespace App\Console\Commands;

use App\Services\SpireService;
use Illuminate\Console\Command;

class SyncSpireCustomers extends Command
{
    protected $signature = 'spire:sync-customers';

    protected $description = 'Import Spire customers into users (skips existing customerno/email; password Test@12345)';

    public function handle(SpireService $spire): int
    {
        $stats = $spire->syncCustomerNumbers(function ($s) {
            $this->line("Processed {$s['spire_records']} | inserted {$s['inserted']} | linked {$s['linked']} | updated {$s['updated']} | skipped {$s['skipped']}");
        });

        $this->info('Syncing customer addresses and contacts from Spire...');
        $contactStats = $spire->syncCustomerContacts();
        $stats = array_merge($stats, $contactStats);

        $this->info('Syncing customer communications and notes from Spire...');
        $commStats = $spire->syncCustomerCommunications();
        $stats = array_merge($stats, [
            'communications_synced' => $commStats['communications'],
            'notes_synced'          => $commStats['notes'],
        ]);

        $this->info('Done.');
        $this->table(array_keys($stats), [array_values($stats)]);

        return self::SUCCESS;
    }
}
