<?php

namespace Tests;

use Dotenv\Dotenv;
use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $basePath = dirname(__DIR__);

        $_SERVER['APP_ENV'] = 'testing';
        $_ENV['APP_ENV'] = 'testing';
        putenv('APP_ENV=testing');

        $fallbackDb = [
            'DB_CONNECTION' => $_SERVER['DB_CONNECTION'] ?? 'mysql',
            'DB_HOST'       => $_SERVER['DB_HOST'] ?? '127.0.0.1',
            'DB_PORT'       => $_SERVER['DB_PORT'] ?? '3306',
            'DB_DATABASE'   => $_SERVER['DB_DATABASE'] ?? 'cancard_testing',
            'DB_USERNAME'   => $_SERVER['DB_USERNAME'] ?? 'root',
            'DB_PASSWORD'   => $_SERVER['DB_PASSWORD'] ?? '',
        ];

        $testingEnv = file_exists($basePath.'/.env.testing')
            ? Dotenv::parse(file_get_contents($basePath.'/.env.testing'))
            : [];

        foreach ($fallbackDb as $dbKey => $defaultVal) {
            $val = array_key_exists($dbKey, $testingEnv)
                ? (string) ($testingEnv[$dbKey] ?? '')
                : (string) $defaultVal;
            $_SERVER[$dbKey] = $val;
            $_ENV[$dbKey] = $val;
            putenv("{$dbKey}={$val}");
        }

        $app = require __DIR__.'/../bootstrap/app.php';

        if (file_exists($basePath.'/.env.testing')) {
            $app->loadEnvironmentFrom('.env.testing');
        }

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
