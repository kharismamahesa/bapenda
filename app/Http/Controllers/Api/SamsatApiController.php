<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SamsatBerita;
use App\Models\SamsatFaq;
use App\Models\SamsatFaqKategori;
use App\Models\SamsatLayanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SamsatApiController extends Controller
{
    /**
     * Daftar berita berdasarkan kantor_id (wajib).
     */
    public function beritaIndex(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'kantor_id' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'in:0,1,all'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ], [
            'kantor_id.required' => 'Parameter kantor_id wajib diisi.',
            'kantor_id.integer' => 'Parameter kantor_id harus berupa angka.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $query = SamsatBerita::query()
            ->where('kantor_id', $request->integer('kantor_id'))
            ->orderByDesc('created_date')
            ->orderByDesc('id');

        $status = $request->input('status', '1');
        if ($status !== 'all') {
            $query->where('status', (int) $status);
        }

        $perPage = $request->integer('per_page', 10);
        $berita = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data berita Samsat berhasil dimuat.',
            'data' => $berita,
        ]);
    }

    /**
     * Detail satu berita Samsat.
     */
    public function beritaShow(Request $request, int $id): JsonResponse
    {
        $query = SamsatBerita::where('id', $id);

        if ($request->filled('kantor_id')) {
            $query->where('kantor_id', $request->integer('kantor_id'));
        }

        $berita = $query->first();

        if (! $berita) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $berita,
        ]);
    }

    /**
     * Tambah berita Samsat (CRUD UPT).
     */
    public function beritaStore(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:100'],
            'berita' => ['required', 'string'],
            'cover' => ['nullable', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:20'],
            'kantor_id' => ['required', 'integer', 'min:1'],
            'created_id' => ['nullable', 'integer'],
            'status' => ['required', 'in:0,1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $link = $request->filled('link')
            ? Str::limit((string) $request->input('link'), 100, '')
            : Str::limit(Str::slug((string) $request->input('judul')), 100, '');

        $berita = SamsatBerita::create([
            'judul' => $request->input('judul'),
            'link' => $link,
            'berita' => $request->input('berita'),
            'cover' => $request->input('cover', ''),
            'author' => $request->input('author'),
            'created_date' => now(),
            'created_id' => $request->input('created_id'),
            'kantor_id' => $request->integer('kantor_id'),
            'status' => (int) $request->input('status'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berita Samsat berhasil dibuat.',
            'data' => $berita,
        ], 201);
    }

    /**
     * Update berita Samsat (CRUD UPT).
     */
    public function beritaUpdate(Request $request, int $id): JsonResponse
    {
        $query = SamsatBerita::where('id', $id);

        if ($request->filled('kantor_id')) {
            $query->where('kantor_id', $request->integer('kantor_id'));
        }

        $berita = $query->first();

        if (! $berita) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan atau bukan milik kantor ini.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul' => ['sometimes', 'required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:100'],
            'berita' => ['sometimes', 'required', 'string'],
            'cover' => ['nullable', 'string', 'max:200'],
            'author' => ['sometimes', 'required', 'string', 'max:20'],
            'status' => ['sometimes', 'required', 'in:0,1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $berita->fill($request->only(['judul', 'link', 'berita', 'cover', 'author', 'status']));
        $berita->save();

        return response()->json([
            'success' => true,
            'message' => 'Berita Samsat berhasil diperbarui.',
            'data' => $berita,
        ]);
    }

    /**
     * Hapus berita Samsat (CRUD UPT).
     */
    public function beritaDestroy(Request $request, int $id): JsonResponse
    {
        $query = SamsatBerita::where('id', $id);

        if ($request->filled('kantor_id')) {
            $query->where('kantor_id', $request->integer('kantor_id'));
        }

        $berita = $query->first();

        if (! $berita) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan atau bukan milik kantor ini.',
            ], 404);
        }

        $berita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita Samsat berhasil dihapus.',
        ]);
    }

    /**
     * Daftar semua kategori FAQ Samsat (tanpa parameter).
     */
    public function faqKategoriIndex(): JsonResponse
    {
        $kategori = SamsatFaqKategori::orderBy('id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data kategori FAQ Samsat berhasil dimuat.',
            'data' => $kategori,
        ]);
    }

    /**
     * Daftar FAQ Samsat (opsional filter id_kategori_faq).
     */
    public function faqIndex(Request $request): JsonResponse
    {
        $query = SamsatFaq::with('kategori')->orderByDesc('id_faq');

        if ($request->filled('id_kategori_faq')) {
            $query->where('id_kategori_faq', $request->integer('id_kategori_faq'));
        }

        return response()->json([
            'success' => true,
            'message' => 'Data FAQ Samsat berhasil dimuat.',
            'data' => $query->get(),
        ]);
    }

    /**
     * Daftar layanan Samsat beserta komponennya (opsional filter kantor_id).
     */
    public function layananIndex(Request $request): JsonResponse
    {
        $query = SamsatLayanan::with('komponen')->orderBy('id');

        if ($request->filled('kantor_id')) {
            $query->where('kantor_id', $request->integer('kantor_id'));
        }

        return response()->json([
            'success' => true,
            'message' => 'Data layanan Samsat berhasil dimuat.',
            'data' => $query->get(),
        ]);
    }

    /**
     * Detail layanan Samsat beserta komponennya.
     */
    public function layananShow(Request $request, int $id): JsonResponse
    {
        $query = SamsatLayanan::with('komponen')->where('id', $id);

        if ($request->filled('kantor_id')) {
            $query->where('kantor_id', $request->integer('kantor_id'));
        }

        $layanan = $query->first();

        if (! $layanan) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $layanan,
        ]);
    }
}
