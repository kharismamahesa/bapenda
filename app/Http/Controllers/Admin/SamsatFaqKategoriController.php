<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SamsatFaqKategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SamsatFaqKategoriController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function index()
    {
        return view('admin.samsat_faq_kategori.index');
    }

    public function data(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $requestedLength = (int) $request->input('length', 10);
        $length = $requestedLength < 0 ? 100 : min(100, max(1, $requestedLength));
        $searchValue = $request->input('search.value', '');
        $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 100) : '';

        $query = SamsatFaqKategori::withCount('faqs');
        $recordsTotal = SamsatFaqKategori::count();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kategori', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        $columns = [
            0 => 'id',
            1 => 'kategori',
            2 => 'keterangan',
            3 => 'faqs_count',
            4 => 'created_datetime',
        ];

        if ($request->filled('order.0.column')) {
            $orderColumnIndex = (int) $request->input('order.0.column');
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColumnIndex > 0 && isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->orderByDesc('id');
            }
        } else {
            $query->orderByDesc('id');
        }

        $items = $query->skip($start)->take($length)->get();

        $data = [];
        $no = $start + 1;
        foreach ($items as $item) {
            $data[] = [
                'no' => $no++,
                'id' => $item->id,
                'kategori' => '<span class="fw-semibold text-dark">'.e($item->kategori).'</span>',
                'keterangan' => '<span class="text-muted small">'.e($item->keterangan ?: '-').'</span>',
                'total_faq' => '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-2.5 py-1">'.$item->faqs_count.' FAQ</span>',
                'created_datetime' => '<span class="text-muted small">'.($item->created_datetime ? $item->created_datetime->format('d M Y, H:i') : '-').'</span>',
                'aksi' => '
                    <div class="table-action-buttons">
                        <button type="button" class="btn btn-primary btn-icon-action btn-edit" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit kategori" aria-label="Edit kategori">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-icon-action btn-delete" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus kategori" aria-label="Hapus kategori">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                ',
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kategori' => 'required|string|max:50|unique:samsat_faq_kategori,kategori',
            'keterangan' => 'nullable|string',
        ], [
            'kategori.required' => 'Nama kategori wajib diisi.',
            'kategori.max' => 'Nama kategori maksimal 50 karakter.',
            'kategori.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $kategori = SamsatFaqKategori::create([
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
            'created_datetime' => now(),
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori FAQ Samsat berhasil ditambahkan.',
            'data' => $kategori,
        ], 201);
    }

    public function show($id)
    {
        $kategori = SamsatFaqKategori::find((int) $id);

        if (! $kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori FAQ tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $kategori,
        ]);
    }

    public function update(Request $request, $id)
    {
        $kategori = SamsatFaqKategori::find((int) $id);

        if (! $kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori FAQ tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kategori' => 'required|string|max:50|unique:samsat_faq_kategori,kategori,'.$kategori->id.',id',
            'keterangan' => 'nullable|string',
        ], [
            'kategori.required' => 'Nama kategori wajib diisi.',
            'kategori.max' => 'Nama kategori maksimal 50 karakter.',
            'kategori.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $kategori->update([
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori FAQ Samsat berhasil diperbarui.',
            'data' => $kategori,
        ]);
    }

    public function destroy($id)
    {
        $kategori = SamsatFaqKategori::find((int) $id);

        if (! $kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori FAQ tidak ditemukan.',
            ], 404);
        }

        if ($kategori->faqs()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori ini masih digunakan oleh data FAQ. Hapus atau pindahkan FAQ terkait terlebih dahulu.',
            ], 422);
        }

        $kategori->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori FAQ Samsat berhasil dihapus.',
        ]);
    }
}
