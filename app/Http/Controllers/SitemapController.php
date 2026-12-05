<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\HalamanKonten;
use App\Models\Regulasi;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $entries = collect([
            ['loc' => route('beranda'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('pajak-kendaraan.index'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('mata-pajak.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('berita.index'), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => route('video.index'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => route('survei.index'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('pengaduan.index'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('regulasi.index'), 'changefreq' => 'weekly', 'priority' => '0.7'],
        ]);

        if (Schema::hasTable('halaman_konten')) {
            foreach (HalamanKonten::orderBy('judul')->get(['slug', 'updated_at']) as $page) {
                $routeName = str_starts_with((string) $page->slug, 'profil/') ? 'profil.show' : 'halaman.show';
                $entries->push([
                    'loc' => route($routeName, $page->slug),
                    'lastmod' => $page->updated_at ? Carbon::parse($page->updated_at)->toAtomString() : null,
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ]);
            }
        }

        if (Schema::hasTable('berita')) {
            foreach (Berita::where('status', 1)->orderByDesc('tanggal_berita')->get(['url', 'id_berita', 'tanggal_berita']) as $item) {
                $entries->push([
                    'loc' => route('berita.show', $item->url ?: $item->id_berita),
                    'lastmod' => $item->tanggal_berita ? Carbon::parse($item->tanggal_berita)->toAtomString() : null,
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ]);
            }
        }

        if (Schema::hasTable('regulasi')) {
            foreach (Regulasi::orderByDesc('created_datetime')->get(['id_regulasi']) as $item) {
                $entries->push([
                    'loc' => route('regulasi.index') . '#regulasi-' . $item->id_regulasi,
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ]);
            }
        }

        if (Schema::hasTable('video')) {
            foreach (Video::orderByDesc('id')->get(['id']) as $item) {
                $entries->push([
                    'loc' => route('video.index') . '#video-' . $item->id,
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ]);
            }
        }

        $entries = $entries
            ->filter(fn (array $entry) => Str::startsWith($entry['loc'], ['http://', 'https://']))
            ->unique('loc')
            ->values();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($entries as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            if (! empty($entry['lastmod'])) {
                $xml .= '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $entry['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
