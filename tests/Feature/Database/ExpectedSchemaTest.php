<?php

namespace Tests\Feature\Database;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Contract: after migrate:fresh, every table the codebase migrations define must exist.
 *
 * Feature tests can still pass when your real MySQL DB was wrong or incomplete because
 * they run against an isolated SQLite schema built only from migrations. This test does
 * not compare to production data or legacy tables — it only proves the migration set
 * produces a complete minimal schema.
 */
class ExpectedSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_expected_tables_exist_after_migrations(): void
    {
        $missing = [];
        foreach ($this->requiredTables() as $table) {
            if (! Schema::hasTable($table)) {
                $missing[] = $table;
            }
        }

        $this->assertSame(
            [],
            $missing,
            'Missing table(s) after migrations: '.implode(', ', $missing)
            .'. Add/fix migrations or update requiredTables() when the schema changes.'
        );
    }

    /**
     * All Schema::create targets from database/migrations (+ Spatie permission tables).
     * When you add a new migration that creates a table, append the name here.
     *
     * @return string[]
     */
    protected function requiredTables(): array
    {
        $tables = [
            'addresses',
            'admins',
            'applications',
            'blog_categories',
            'cart',
            'categories',
            'coupons',
            'countries',
            'currencies',
            'customertypes',
            'failed_jobs',
            'faqs',
            'favorites',
            'jobs',
            'news',
            'newsletter',
            'order_items',
            'order_payment',
            'order_statuses',
            'orders',
            'password_resets',
            'personal_access_tokens',
            'product_advice',
            'productgalleries',
            'products',
            'provinces',
            'quotes',
            'quoteitems',
            'refunds',
            'reviews',
            'saved_for_later_items',
            'sessions',
            'settings',
            'tax_rates',
            'user_application',
            'user_reviews',
            'users',
            'permissions',
            'roles',
            'model_has_permissions',
            'model_has_roles',
            'role_has_permissions',
        ];

        sort($tables);

        return $tables;
    }
}
