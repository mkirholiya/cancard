<?php

namespace App\Providers;

use App\Services\SecretsManagerService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Log;

class SecretsManagerServiceProvider extends ServiceProvider
{
    /**
     * Register the service and immediately apply secrets so that all
     * subsequent providers and config reads see the correct values.
     *
     * This provider must be listed BEFORE other application providers
     * in config/app.php to guarantee secrets are available in time.
     */
    public function register(): void
    {
        $this->app->singleton(SecretsManagerService::class);

        // Skip entirely when secrets manager is disabled
        if (!config('aws.secrets_manager.enabled')) {
            return;
        }

        try {
            /** @var SecretsManagerService $service */
            $service = $this->app->make(SecretsManagerService::class);
            $service->apply();
        } catch (\Throwable $e) {
            // Never let a Secrets Manager failure crash the application.
            // Log and continue – the app will use the local .env values as fallback.
            Log::error('SecretsManagerServiceProvider: failed to apply secrets – falling back to .env values.', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
        }
    }

    public function boot(): void
    {
        //
    }
}
