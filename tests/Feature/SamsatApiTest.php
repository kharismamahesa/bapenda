<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SamsatApiTest extends TestCase
{
    public function test_samsat_api_menolak_request_tanpa_api_key(): void
    {
        Config::set('services.samsat.api_key', 'test-samsat-key');

        $response = $this->getJson('/api/samsat/faq-kategori');

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_samsat_api_menolak_api_key_salah(): void
    {
        Config::set('services.samsat.api_key', 'test-samsat-key');

        $response = $this->withHeader('X-API-Key', 'wrong-key')
            ->getJson('/api/samsat/faq-kategori');

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_samsat_berita_wajib_parameter_kantor_id(): void
    {
        Config::set('services.samsat.api_key', 'test-samsat-key');

        $response = $this->withHeader('X-API-Key', 'test-samsat-key')
            ->getJson('/api/samsat/berita');

        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }
}
