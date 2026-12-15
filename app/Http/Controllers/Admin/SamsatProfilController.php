<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\SamsatProfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SamsatProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (! $this->canAccess($user)) {
            abort(403, 'Akses profil SAMSAT tidak diizinkan untuk kantor ini.');
        }

        $kantor = $this->kantorRow((int) $user->id_uptup);
        $kantorLabel = $kantor
            ? $this->formatKantorLabel($kantor->Status ?? null, $kantor->NamaUPTUP ?? null, (int) $user->id_uptup)
            : 'Kantor tidak ditemukan';

        $profil = SamsatProfil::firstOrCreate(
            ['kantor_id' => (int) $user->id_uptup],
            ['jabatan_pimpinan' => 'Kepala UPT']
        );

        return view('admin.samsat_profil.index', [
            'profil' => $profil,
            'kantorLabel' => $kantorLabel,
            'kantorId' => (int) $user->id_uptup,
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        if (! $this->canAccess($user)) {
            abort(403, 'Akses profil SAMSAT tidak diizinkan untuk kantor ini.');
        }

        $validated = $request->validate([
            'nama_pimpinan' => 'nullable|string|max:150',
            'jabatan_pimpinan' => 'nullable|string|max:150',
            'foto_pimpinan' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hero_website' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sambutan' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'alamat' => 'nullable|string',
            'jam_layanan' => 'nullable|string|max:5000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'maps_url' => 'nullable|url|max:500',
            'hapus_foto_pimpinan' => 'nullable|boolean',
            'hapus_hero_website' => 'nullable|boolean',
        ], [
            'foto_pimpinan.image' => 'File foto pimpinan harus berupa gambar.',
            'foto_pimpinan.max' => 'Ukuran foto pimpinan maksimal 2MB.',
            'hero_website.image' => 'File hero website harus berupa gambar.',
            'hero_website.max' => 'Ukuran hero website maksimal 4MB.',
            'email.email' => 'Format email tidak valid.',
            'latitude.between' => 'Latitude harus antara -90 sampai 90.',
            'longitude.between' => 'Longitude harus antara -180 sampai 180.',
        ]);

        $profil = SamsatProfil::firstOrCreate(['kantor_id' => (int) $user->id_uptup]);

        $fotoPath = $profil->foto_pimpinan;
        $heroPath = $profil->hero_website;
        $uploadDir = public_path('uploads/samsat-profil');
        $validated['jam_layanan'] = $this->sanitizeBasicHtml($validated['jam_layanan'] ?? null);

        if ($request->boolean('hapus_foto_pimpinan') && $fotoPath) {
            $this->deleteLocalImage($fotoPath);
            $fotoPath = null;
        }

        if ($request->boolean('hapus_hero_website') && $heroPath) {
            $this->deleteLocalImage($heroPath);
            $heroPath = null;
        }

        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        if ($request->hasFile('foto_pimpinan')) {
            $file = $request->file('foto_pimpinan');
            $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'pimpinan-'.((int) $user->id_uptup).'-'.now()->format('YmdHis').'-'.Str::lower(Str::random(6)).'.'.$extension;
            $file->move($uploadDir, $filename);

            if ($fotoPath) {
                $this->deleteLocalImage($fotoPath);
            }

            $fotoPath = 'uploads/samsat-profil/'.$filename;
        }

        if ($request->hasFile('hero_website')) {
            $file = $request->file('hero_website');
            $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'hero-'.((int) $user->id_uptup).'-'.now()->format('YmdHis').'-'.Str::lower(Str::random(6)).'.'.$extension;
            $file->move($uploadDir, $filename);

            if ($heroPath) {
                $this->deleteLocalImage($heroPath);
            }

            $heroPath = 'uploads/samsat-profil/'.$filename;
        }

        $profil->fill([
            'nama_pimpinan' => $validated['nama_pimpinan'] ?? null,
            'jabatan_pimpinan' => $validated['jabatan_pimpinan'] ?? null,
            'foto_pimpinan' => $fotoPath,
            'hero_website' => $heroPath,
            'sambutan' => $validated['sambutan'] ?? null,
            'telepon' => $validated['telepon'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'email' => $validated['email'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'jam_layanan' => $validated['jam_layanan'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'facebook_url' => $validated['facebook_url'] ?? null,
            'instagram_url' => $validated['instagram_url'] ?? null,
            'tiktok_url' => $validated['tiktok_url'] ?? null,
            'youtube_url' => $validated['youtube_url'] ?? null,
            'maps_url' => $validated['maps_url'] ?? null,
        ]);
        $profil->save();

        return redirect()
            ->route('admin.samsat-profil.index')
            ->with('status', 'Profil SAMSAT berhasil disimpan.');
    }

    private function canAccess($user): bool
    {
        if (! $user || $user->role !== 'uptup' || ! $user->id_uptup) {
            return false;
        }

        $allowedOffices = AppSetting::getIntArray('SAMSAT_WEBSITE', config('services.samsat.website_offices', []));

        return in_array((int) $user->id_uptup, $allowedOffices, true);
    }

    private function kantorRow(int $kodeWilayah): ?object
    {
        return DB::table('wilayah_samsat')
            ->select('KodeWilayah', 'Status', 'NamaUPTUP')
            ->where('KodeWilayah', $kodeWilayah)
            ->first();
    }

    private function formatKantorLabel($status, $namaUptup, $kodeWilayah = null): string
    {
        $label = trim((string) $status.' '.(string) $namaUptup);

        if ($label !== '') {
            return $label;
        }

        return $kodeWilayah ? 'Kantor #'.$kodeWilayah : '-';
    }

    private function sanitizeBasicHtml(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $html = trim($html);
        if ($html === '') {
            return null;
        }

        $html = preg_replace('/<\s*(script|style|iframe|object|embed|form)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html);
        $html = preg_replace_callback('/<span\b([^>]*)>(.*?)<\/span>/is', function (array $matches): string {
            $style = $matches[1];
            $inner = $matches[2];

            if (preg_match('/font-weight\s*:\s*(?:bold|[6-9]00)/i', $style)) {
                $inner = '<b>'.$inner.'</b>';
            }
            if (preg_match('/font-style\s*:\s*italic/i', $style)) {
                $inner = '<i>'.$inner.'</i>';
            }
            if (preg_match('/text-decoration[^:]*:\s*[^;]*underline/i', $style)) {
                $inner = '<u>'.$inner.'</u>';
            }

            return $inner;
        }, $html);
        $html = strip_tags($html, '<ol><ul><li><br><b><strong><i><em><u><p>');

        $html = preg_replace('/<([a-z0-9]+)\b[^>]*>/i', '<$1>', $html);
        $html = preg_replace('/<\/([a-z0-9]+)\b[^>]*>/i', '</$1>', $html);

        return trim($html) !== '' ? trim($html) : null;
    }

    private function deleteLocalImage(?string $path): void
    {
        if (! $path || preg_match('/^https?:\/\//i', $path)) {
            return;
        }

        $relative = ltrim(str_replace('\\', '/', $path), '/');
        $candidates = array_unique([
            public_path($relative),
            public_path('uploads/samsat-profil/'.basename($relative)),
        ]);

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                @unlink($candidate);
            }
        }
    }
}
