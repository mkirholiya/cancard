<?php

namespace Tests\Concerns;

use Illuminate\Testing\TestResponse;

trait AssertsWebResponses
{
    /**
     * Assert a typical HTML page: 2xx, text/html, non-empty body, optional content checks.
     *
     * @param  string[]  $mustContain  Substrings that must appear in the raw body (case-sensitive).
     */
    protected function assertHtmlPage(TestResponse $response, array $mustContain = []): void
    {
        $response->assertSuccessful();

        $contentType = strtolower((string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString(
            'text/html',
            $contentType,
            'Expected Content-Type to be HTML, got: '.$response->headers->get('Content-Type')
        );

        $content = (string) $response->getContent();
        $this->assertNotSame('', $content, 'HTML response body should not be empty');

        foreach ($mustContain as $fragment) {
            $this->assertStringContainsString(
                $fragment,
                $content,
                'Expected response body to contain: '.$fragment
            );
        }
    }

    /**
     * Assert JSON response and optional key paths (top-level keys only unless using dot notation via Arr::has).
     *
     * @param  string[]  $topLevelKeys
     */
    protected function assertJsonResponseOk(TestResponse $response, array $topLevelKeys = []): void
    {
        $response->assertOk();
        $contentType = strtolower((string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('json', $contentType);

        $data = $response->json();
        $this->assertIsArray($data);

        foreach ($topLevelKeys as $key) {
            $this->assertArrayHasKey($key, $data, 'JSON missing top-level key: '.$key);
        }
    }
}
