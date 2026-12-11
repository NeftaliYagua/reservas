<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_documentation_page_boots(): void
    {
        $this->markSystemAsInstalled();
        $this->withoutVite();
        $response = $this->get('/api/documentation');
        $response->assertOk();
        $response->assertSee('swagger-ui', false);
    }
}
