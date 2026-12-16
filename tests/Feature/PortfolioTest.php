<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private const CSV = "id;date;type;asset;amount;costBasis;bondCapital;bondValue;etfCapital;etfValue;currentValue;note\r\none;2026-01-01;opening;;;;100;110;0;0;;start\r\n";

    public function test_portfolios_are_private_and_reject_stale_or_invalid_writes(): void
    {
        $first = User::factory()->create(['username' => 'portfolio-one']);
        $second = User::factory()->create(['username' => 'portfolio-two']);

        $this->get('/portfolio')->assertRedirect('/login');
        $this->actingAs($first)->get('/portfolio')->assertOk();
        $this->actingAs($first)->get('/portfolio/data')
            ->assertOk()
            ->assertExactJson([
                'csv' => "id;date;type;asset;amount;costBasis;bondCapital;bondValue;etfCapital;etfValue;currentValue;note\r\n",
                'revision' => 0,
            ]);

        $this->actingAs($first)->putJson('/portfolio/data', [
            'csv' => self::CSV,
            'revision' => 0,
        ])->assertOk()->assertExactJson(['revision' => 1]);

        $this->actingAs($first)->getJson('/portfolio/data')
            ->assertOk()
            ->assertExactJson(['csv' => self::CSV, 'revision' => 1]);
        $this->actingAs($second)->getJson('/portfolio/data')
            ->assertOk()
            ->assertExactJson([
                'csv' => "id;date;type;asset;amount;costBasis;bondCapital;bondValue;etfCapital;etfValue;currentValue;note\r\n",
                'revision' => 0,
            ]);

        $this->actingAs($second)->putJson('/portfolio/data', [
            'csv' => 'bad data',
            'revision' => 0,
        ])->assertUnprocessable();
        $this->actingAs($first)->putJson('/portfolio/data', [
            'csv' => self::CSV,
            'revision' => 0,
        ])->assertStatus(409);
        $this->actingAs($first)->putJson('/portfolio/data', [
            'csv' => self::CSV,
            'revision' => 1,
        ])->assertOk()->assertExactJson(['revision' => 2]);
    }

    public function test_portfolio_page_has_no_cache_headers(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/portfolio')
            ->assertOk()
            ->assertHeader('cache-control', 'no-store, private');
    }
}
