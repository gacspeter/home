<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiVersionTest extends TestCase
{
    public function test_the_api_reports_laravels_version(): void
    {
        $this->getJson('/api/version')
            ->assertOk()
            ->assertExactJson(['laravel' => app()->version()]);
    }
}
