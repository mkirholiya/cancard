<?php

namespace App\Services;

use Aws\SecretsManager\SecretsManagerClient;
use Aws\Exception\AwsException;
use Illuminate\Support\Facades\Log;

class SecretsManagerService
{
    /**
     * Maps environment variable names to one or more Laravel config paths.
     *
     * @var array<string, string|array>
     */
    protected static $configMap = [

        // ── Database ──────────────────────────────────────────────────────
        'DB_HOST'     => 'database.connections.mysql.host',
        'DB_PORT'     => 'database.connections.mysql.port',
        'DB_DATABASE' => 'database.connections.mysql.database',
        'DB_USERNAME' => 'database.connections.mysql.username',
        'DB_PASSWORD' => 'database.connections.mysql.password',

        // ── Mail ──────────────────────────────────────────────────────────
        'MAIL_HOST'         => 'mail.mailers.smtp.host',
        'MAIL_PORT'         => 'mail.mailers.smtp.port',
        'MAIL_USERNAME'     => 'mail.mailers.smtp.username',
        'MAIL_PASSWORD'     => 'mail.mailers.smtp.password',
        'MAIL_ENCRYPTION'   => 'mail.mailers.smtp.encryption',
        'MAIL_FROM_ADDRESS' => 'mail.from.address',
        'MAIL_FROM_NAME'    => 'mail.from.name',

        // ── Stripe ────────────────────────────────────────────────────────
        'STRIPE_KEY'            => ['services.stripe.key', 'services.stripe.publishable'],
        'STRIPE_SECRET'         => 'services.stripe.secret',
        'STRIPE_WEBHOOK_SECRET' => 'services.stripe.webhook_secret',

        // ── TaxJar ────────────────────────────────────────────────────────
        'TAXJAR_API_KEY' => 'services.taxjar.api_key',
        'TAXJAR_API_URL' => 'services.taxjar.api_url',

        // ── ShipEngine ────────────────────────────────────────────────────
        'SHIPENGINE_API_KEY'                 => 'services.shipengine.api_key',
        'SHIPENGINE_FALLBACK_RATE'           => 'services.shipengine.fallback_rate',
        'SHIPENGINE_FREE_SHIPPING_THRESHOLD' => 'services.shipengine.free_shipping_threshold',

        // ── Google ────────────────────────────────────────────────────────
        'GOOGLE_GEOCODE_API_KEY' => 'services.google.geocode_api_key',

        // ── OpenAI ────────────────────────────────────────────────────────
        'OPENAI_API_KEY' => 'services.openai.api_key',

        // ── Recaptcha ─────────────────────────────────────────────────────
        'RECAPTCHA_SITE_KEY'   => 'services.recaptcha.site_key',
        'RECAPTCHA_SECRET_KEY' => 'services.recaptcha.secret_key',

        // ── Plivo ─────────────────────────────────────────────────────────
        'PLIVO_AUTH_ID'      => 'plivo.auth_id',
        'PLIVO_AUTH_TOKEN'   => 'plivo.auth_token',
        'PLIVO_PHONE_NUMBER' => 'plivo.phone_number',

        // ── App ───────────────────────────────────────────────────────────
        'APP_KEY' => 'app.key',
        'APP_URL' => 'app.url',
    ];

    /**
     * Fetch secrets from AWS Secrets Manager and apply them to the
     * running environment and Laravel config.
     *
     * @return bool
     */
    public function apply(): bool
    {
        if (!config('aws.secrets_manager.enabled')) {
            return false;
        }

        $secretName = config('aws.secrets_manager.secret_name');

        if (empty($secretName)) {
            Log::warning('SecretsManager: AWS_SECRETS_MANAGER_SECRET_NAME is not set.');
            return false;
        }

        if (!class_exists(SecretsManagerClient::class)) {
            Log::warning('SecretsManager: aws/aws-sdk-php is missing – run composer require aws/aws-sdk-php on the server.');
            return false;
        }

        try {
            $secrets = $this->fetchSecrets($secretName);

            if (empty($secrets)) {
                Log::warning('SecretsManager: secret returned an empty payload.', ['secret' => $secretName]);
                return false;
            }

            $this->applyToEnvironment($secrets);
            $this->applyToConfig($secrets);

            Log::info('SecretsManager: secrets loaded.', ['secret' => $secretName]);

            return true;

        } catch (AwsException $e) {
            Log::error('SecretsManager: AWS error.', [
                'code'    => $e->getAwsErrorCode(),
                'message' => $e->getAwsErrorMessage(),
            ]);
        } catch (\Exception $e) {
            Log::error('SecretsManager: unexpected error.', ['message' => $e->getMessage()]);
        }

        return false;
    }

    /**
     * Fetch and decode the secret JSON string from AWS Secrets Manager.
     *
     * @param  string $secretName
     * @return array<string, string>
     */
    protected function fetchSecrets(string $secretName): array
    {
        $client = new SecretsManagerClient([
            'version'     => 'latest',
            'region'      => config('aws.region', 'us-east-1'),
            'credentials' => [
                'key'    => config('aws.key'),
                'secret' => config('aws.secret'),
            ],
        ]);

        $result = $client->getSecretValue([
            'SecretId'     => $secretName,
            'VersionStage' => 'AWSCURRENT',
        ]);

        $secretString = $result['SecretString'] ?? null;

        if ($secretString === null) {
            throw new \RuntimeException('SecretsManager: binary secrets are not supported – use a JSON string secret.');
        }

        $decoded = json_decode($secretString, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('SecretsManager: secret is not valid JSON – ' . json_last_error_msg());
        }

        return $decoded;
    }

    /**
     * Push each secret value into the PHP environment.
     *
     * @param  array<string, string> $secrets
     */
    protected function applyToEnvironment(array $secrets): void
    {
        foreach ($secrets as $key => $value) {
            $value = is_array($value) ? json_encode($value) : (string) $value;

            putenv("{$key}={$value}");
            $_ENV[$key]    = $value;
            $_SERVER[$key] = $value;
        }
    }

    /**
     * Override Laravel config values with the fetched secrets.
     *
     * @param  array<string, string> $secrets
     */
    protected function applyToConfig(array $secrets): void
    {
        foreach ($secrets as $envKey => $value) {
            if ($envKey === 'SHIPENGINE_CARRIER_IDS') {
                config(['services.shipengine.carrier_ids' => $value ? array_map('trim', explode(',', $value)) : []]);
                continue;
            }

            $configPaths = static::$configMap[$envKey] ?? null;

            if ($configPaths === null) {
                continue;
            }

            foreach ((array) $configPaths as $path) {
                config([$path => $value]);
            }
        }
    }
}
