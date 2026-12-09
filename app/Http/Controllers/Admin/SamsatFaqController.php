<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SamsatFaq;
use App\Models\SamsatFaqKategori;
use App\Support\HtmlContentSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SamsatFaqController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function index()
    {
        $kategoriList = SamsatFaqKategori::orderBy('kategori')->get();

        return view('admin.samsat_faq.index', compact('kategoriList'));
    }

    public function data(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $requestedLength = (int) $request->input('length', 10);
        $length = $requestedLength < 0 ? 100 : min(100, max(1, $requestedLength));
        $searchValue = $request->input('search.value', '');
        $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 100) : '';
        $kategoriFilter = $request->input('kategori_filter');

        $query = SamsatFaq::with('kategori');
        $recordsTotal = SamsatFaq::count();

        if ($kategoriFilter !== null && $kategoriFilter !== '' && $kategoriFilter !== 'all') {
            $query->where('id_kategori_faq', (int) $kategoriFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('informasi', 'like', "%{$search}%")
                    ->orWhereHas('kategori', function ($qk) use ($search) {
                        $qk->where('kategori', 'like', "%{$search}%");
                    });
            });
        }

        $recordsFiltered = (clone $query)->count();

        $columns = [
            0 => 'id_faq',
            1 => 'judul',
            2 => 'id_kategori_faq',
            3 => 'created_datetime',
        ];

        if ($request->filled('order.0.column')) {
            $orderColumnIndex = (int) $request->input('order.0.column');
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColumnIndex > 0 && isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
                if ($columns[$orderColumnIndex] !== 'id_faq') {
                    $query->orderByDesc('id_faq');
                }
            } else {
                $query->orderByDesc('id_faq');
            }
        } else {
            $query->orderByDesc('id_faq');
        }

        $items = $query->skip($start)->take($length)->get();

        $data = [];
        $no = $start + 1;
        foreach ($items as $item) {
            $kategoriNama = $item->kategori ? $item->kategori->kategori : '-';
            $tgl = $item->created_datetime ? $item->created_datetime->format('d M Y, H:i') : '-';

            $data[] = [
                'no' => $no++,
                'id_faq' => $item->id_faq,
                'judul' => '<div class="fw-semibold text-dark">'.e($item->judul).'</div>',
                'kategori' => '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-2.5 py-1">'.e($kategoriNama).'</span>',
                'created_datetime' => '<span class="text-muted small">'.$tgl.'</span>',
                'aksi' => '
                    <div class="table-action-buttons">
                        <button type="button" class="btn btn-info btn-icon-action btn-view" data-id="'.$item->id_faq.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat detail" aria-label="Lihat detail">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-primary btn-icon-action btn-edit" data-id="'.$item->id_faq.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit FAQ" aria-label="Edit FAQ">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-icon-action btn-delete" data-id="'.$item->id_faq.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus FAQ" aria-label="Hapus FAQ">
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
        if (is_string($request->input('informasi'))) {
            $request->merge(['informasi' => HtmlContentSanitizer::sanitize($request->input('informasi'))]);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string',
            'id_kategori_faq' => 'required|integer|exists:samsat_faq_kategori,id',
            'informasi' => 'required|string',
        ], [
            'judul.required' => 'Pertanyaan / judul FAQ wajib diisi.',
            'id_kategori_faq.required' => 'Kategori FAQ wajib dipilih.',
            'id_kategori_faq.exists' => 'Kategori FAQ tidak valid.',
            'informasi.required' => 'Jawaban / informasi FAQ wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $faq = SamsatFaq::create([
            'judul' => $request->judul,
            'id_kategori_faq' => (int) $request->id_kategori_faq,
            'informasi' => $request->informasi,
            'created_datetime' => now(),
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'FAQ Samsat berhasil ditambahkan.',
            'data' => $faq,
        ], 201);
    }

    public function show($id)
    {
        $faq = SamsatFaq::with('kategori')->find((int) $id);

        if (! $faq) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data FAQ tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id_faq' => $faq->id_faq,
                'judul' => $faq->judul,
                'id_kategori_faq' => $faq->id_kategori_faq,
                'kategori_nama' => $faq->kategori ? $faq->kategori->kategori : '-',
                'informasi' => $faq->informasi,
                'created_datetime' => $faq->created_datetime ? $faq->created_datetime->format('d F Y, H:i') : '-',
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $faq = SamsatFaq::find((int) $id);

        if (! $faq) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data FAQ tidak ditemukan.',
            ], 404);
        }

        if (is_string($request->input('informasi'))) {
            $request->merge(['informasi' => HtmlContentSanitizer::sanitize($request->input('informasi'))]);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string',
            'id_kategori_faq' => 'required|integer|exists:samsat_faq_kategori,id',
            'informasi' => 'required|string',
        ], [
            'judul.required' => 'Pertanyaan / judul FAQ wajib diisi.',
            'id_kategori_faq.required' => 'Kategori FAQ wajib dipilih.',
            'id_kategori_faq.exists' => 'Kategori FAQ tidak valid.',
            'informasi.required' => 'Jawaban / informasi FAQ wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $faq->update([
            'judul' => $request->judul,
            'id_kategori_faq' => (int) $request->id_kategori_faq,
            'informasi' => $request->informasi,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'FAQ Samsat berhasil diperbarui.',
            'data' => $faq,
        ]);
    }

    public function destroy($id)
    {
        $faq = SamsatFaq::find((int) $id);

        if (! $faq) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data FAQ tidak ditemukan.',
            ], 404);
        }

        $faq->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'FAQ Samsat berhasil dihapus.',
        ]);
    }
}
