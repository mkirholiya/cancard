<?php

namespace Tests\Concerns;

use App\Models\Admin;
use Illuminate\Testing\TestResponse;

/**
 * Reusable helpers for testing admin Form Request validation on JSON resource endpoints.
 *
 * Use when store/update return JsonResponse / postJson receives 422 + errors object.
 * For Blade form posts that redirect with session errors, use assertSessionHasErrors instead
 * (see AdminRoleFormValidationTest).
 */
trait ValidatesAdminJsonResource
{
    /**
     * @param  array<string, mixed>  $validBaseline  Minimal valid body; each case merges overrides via array_replace_recursive or merge
     * @param  array<string, array{0: array<string, mixed>, 1: string|list<string>}>  $cases  label => [payloadOverrides, errorKeys]
     */
    protected function assertAdminJsonStoreValidationFails(
        Admin $admin,
        string $storeRouteName,
        array $routeParameters,
        array $validBaseline,
        array $cases
    ): void {
        foreach ($cases as $label => $case) {
            [$overrides, $errorKeys] = $case;
            $payload = array_merge($validBaseline, $overrides);
            $response = $this->actingAs($admin, 'admin')
                ->postJson(route($storeRouteName, $routeParameters), $payload);

            $this->assertJsonResourceValidationResponse($response, $errorKeys, "store case [{$label}]");
        }
    }

    /**
     * @param  array<string, array{0: array<string, mixed>, 1: string|list<string>}>  $cases
     */
    protected function assertAdminJsonUpdateValidationFails(
        Admin $admin,
        string $updateRouteName,
        array $routeParameters,
        array $validBaseline,
        array $cases
    ): void {
        foreach ($cases as $label => $case) {
            [$overrides, $errorKeys] = $case;
            $payload = array_merge($validBaseline, $overrides);
            $response = $this->actingAs($admin, 'admin')
                ->putJson(route($updateRouteName, $routeParameters), $payload);

            $this->assertJsonResourceValidationResponse($response, $errorKeys, "update case [{$label}]");
        }
    }

    /**
     * @param  string|list<string>  $errorKeys
     */
    protected function assertJsonResourceValidationResponse(TestResponse $response, $errorKeys, string $message = ''): void
    {
        $response->assertStatus(422, $message);
        $keys = is_array($errorKeys) ? $errorKeys : [$errorKeys];
        $response->assertJsonValidationErrors($keys, $message);
    }
}
