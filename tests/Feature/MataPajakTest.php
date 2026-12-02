<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MataPajakTest extends TestCase
{
    public function test_halaman_realisasi_mata_pajak_dapat_diakses(): void
    {
        $response = $this->get(route('mata-pajak.index'));

        $response->assertStatus(200);
        $response->assertSee('Data Realtime 6 Mata Pajak');
        $response->assertSee(route('mata-pajak.api'), false);
    }

    public function test_api_realisasi_mata_pajak_mengirim_payload_dan_menormalisasi_enam_pajak(): void
    {
        Config::set('services.bapenda.mata_pajak_url', 'https://apps1.bapenda.riau.go.id/apiv2/matapajak');
        Config::set('services.bapenda.mata_pajak_key', 'bpd2026av2#');

        Http::fake([
            'https://apps1.bapenda.riau.go.id/apiv2/matapajak' => Http::response([
                'status' => 200,
                'message' => 'success',
                'data' => [
                    'target_bbnkb' => '701483017663',
                    'target_pkb' => '1052085166716',
                    'target_ap' => '53628905069',
                    'target_ab' => '1262985504',
                    'target_pajak_rokok' => '549799521532',
                    'target_pbbkb' => '1605098507837',
                    'pajak_rokok' => '445616993650',
                    'pbbkb' => '1251685866553',
                    'bbnkb' => 628693694961,
                    'pkb' => 950481824983,
                    'ab' => 1406426688,
                    'ap' => 50334324480,
                ],
            ], 200),
        ]);

        $response = $this->getJson(route('mata-pajak.api', ['tahun' => 2026]));

        $response->assertStatus(200)
            ->assertHeader('Cache-Control', 'max-age=0, no-store, private')
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tahun', 2026)
            ->assertJsonCount(6, 'data.items')
            ->assertJsonPath('data.items.0.nama', 'Pajak Kendaraan Bermotor')
            ->assertJsonPath('data.items.1.nama', 'Bea Balik Nama Kendaraan')
            ->assertJsonPath('data.items.2.nama', 'Pajak Bahan Bakar Kendaraan')
            ->assertJsonPath('data.items.3.nama', 'Pajak Rokok')
            ->assertJsonPath('data.items.4.nama', 'Pajak Air Permukaan')
            ->assertJsonPath('data.items.5.nama', 'Pajak Alat Berat');

        Http::assertSent(function (HttpClientRequest $request) {
            return $request->url() === 'https://apps1.bapenda.riau.go.id/apiv2/matapajak'
                && $request->method() === 'POST'
                && $request['api_key'] === 'bpd2026av2#'
                && $request['tahun'] === 2026;
        });

        $json = $response->json('data');
        $this->assertEquals(950481824983.0, $json['items'][0]['realisasi']);
        $this->assertEquals(1052085166716.0, $json['items'][0]['target']);
        $this->assertEquals(111.36, $json['items'][5]['persentase']);
        $this->assertEquals(3328219131315.0, $json['total_realisasi']);
        $this->assertEquals(3963358104321.0, $json['total_target']);
    }

    public function test_api_realisasi_mata_pajak_menolak_tahun_tidak_valid(): void
    {
        $response = $this->getJson(route('mata-pajak.api', ['tahun' => 1990]));

        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_api_realisasi_mata_pajak_menangani_konfigurasi_kosong(): void
    {
        Config::set('services.bapenda.mata_pajak_key', '');

        $response = $this->getJson(route('mata-pajak.api'));

        $response->assertStatus(500)
            ->assertJsonPath('success', false);
    }

    public function test_api_realisasi_mata_pajak_menangani_kegagalan_koneksi_upstream(): void
    {
        Config::set('services.bapenda.mata_pajak_url', 'https://apps1.bapenda.riau.go.id/apiv2/matapajak');
        Config::set('services.bapenda.mata_pajak_key', 'bpd2026av2#');

        Http::fake(function () {
            throw new \Illuminate\Http\Client\ConnectionException('Connection timed out');
        });

        $response = $this->getJson(route('mata-pajak.api'));

        $response->assertStatus(503)
            ->assertJsonPath('success', false);
    }
}
