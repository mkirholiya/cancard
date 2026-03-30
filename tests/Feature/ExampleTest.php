<?php

namespace Tests\Feature;

use Tests\Feature\Frontend\FrontendFeatureTestCase;

class ExampleTest extends FrontendFeatureTestCase
{

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
