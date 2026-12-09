<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SamsatLayanan;
use App\Models\SamsatLayananKomponen;
use App\Support\HtmlContentSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SamsatLayananKomponenController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function index(Request $request)
    {
        $layananList = SamsatLayanan::query()
            ->leftJoin('wilayah_samsat', 'samsat_layanan.kantor_id', '=', 'wilayah_samsat.KodeWilayah')
            ->select([
                'samsat_layanan.id',
                'samsat_layanan.jenis_layanan',
                'samsat_layanan.kantor_id',
                'wilayah_samsat.NamaUPTUP as nama_uptup',
            ])
            ->orderBy('samsat_layanan.id')
            ->get();

        $selectedLayananId = $request->filled('layanan_id') ? (string) $request->integer('layanan_id') : 'all';

        return view('admin.samsat_layanan_komponen.index', compact('layananList', 'selectedLayananId'));
    }

    public function data(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $requestedLength = (int) $request->input('length', 10);
        $length = $requestedLength < 0 ? 100 : min(100, max(1, $requestedLength));
        $searchValue = $request->input('search.value', '');
        $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 100) : '';
        $layananFilter = $request->input('layanan_filter');

        $recordsTotal = SamsatLayananKomponen::count();

        $query = SamsatLayananKomponen::query()
            ->leftJoin('samsat_layanan', 'samsat_layanan_komponen.id_layanan', '=', 'samsat_layanan.id')
            ->leftJoin('wilayah_samsat', 'samsat_layanan.kantor_id', '=', 'wilayah_samsat.KodeWilayah')
            ->select([
                'samsat_layanan_komponen.*',
                'samsat_layanan.jenis_layanan',
                'samsat_layanan.kantor_id',
                'wilayah_samsat.NamaUPTUP as nama_uptup',
            ]);

        if ($layananFilter !== null && $layananFilter !== '' && $layananFilter !== 'all') {
            $query->where('samsat_layanan_komponen.id_layanan', (int) $layananFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('samsat_layanan_komponen.komponen', 'like', "%{$search}%")
                    ->orWhere('samsat_layanan_komponen.uraian', 'like', "%{$search}%")
                    ->orWhere('samsat_layanan_komponen.keterangan', 'like', "%{$search}%")
                    ->orWhere('samsat_layanan.jenis_layanan', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count('samsat_layanan_komponen.id');

        $columns = [
            0 => 'samsat_layanan_komponen.id',
            1 => 'samsat_layanan_komponen.komponen',
            2 => 'samsat_layanan.jenis_layanan',
            3 => 'samsat_layanan_komponen.keterangan',
        ];

        if ($request->filled('order.0.column')) {
            $orderColumnIndex = (int) $request->input('order.0.column');
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColumnIndex > 0 && isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
                if ($columns[$orderColumnIndex] !== 'samsat_layanan_komponen.id') {
                    $query->orderByDesc('samsat_layanan_komponen.id');
                }
            } else {
                $query->orderByDesc('samsat_layanan_komponen.id');
            }
        } else {
            $query->orderByDesc('samsat_layanan_komponen.id');
        }

        $items = $query->skip($start)->take($length)->get();

        $data = [];
        $no = $start + 1;
        foreach ($items as $item) {
            $kantorLabel = $item->kantor_id
                ? ($item->nama_uptup ?: 'UPT ID '.$item->kantor_id)
                : 'Umum / Semua Kantor';

            $data[] = [
                'no' => $no++,
                'id' => $item->id,
                'komponen' => '<div class="fw-semibold text-dark">'.e($item->komponen).'</div>',
                'layanan' => '
                    <div>
                        <div class="fw-medium text-dark small">'.e($item->jenis_layanan ?: '-').'</div>
                        <small class="text-muted">'.e($kantorLabel).'</small>
                    </div>
                ',
                'keterangan' => '<span class="text-muted small">'.e($item->keterangan ?: '-').'</span>',
                'aksi' => '
                    <div class="table-action-buttons">
                        <button type="button" class="btn btn-info btn-icon-action btn-view" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat detail" aria-label="Lihat detail">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-primary btn-icon-action btn-edit" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit komponen" aria-label="Edit komponen">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-icon-action btn-delete" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus komponen" aria-label="Hapus komponen">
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
        if (is_string($request->input('uraian'))) {
            $request->merge(['uraian' => HtmlContentSanitizer::sanitize($request->input('uraian'))]);
        }

        $validator = Validator::make($request->all(), [
            'id_layanan' => 'required|integer|exists:samsat_layanan,id',
            'komponen' => 'required|string|max:500',
            'uraian' => 'required|string',
            'keterangan' => 'nullable|string',
        ], [
            'id_layanan.required' => 'Layanan Samsat wajib dipilih.',
            'id_layanan.exists' => 'Layanan Samsat tidak valid.',
            'komponen.required' => 'Nama komponen layanan wajib diisi.',
            'komponen.max' => 'Nama komponen maksimal 500 karakter.',
            'uraian.required' => 'Uraian komponen wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $komponen = SamsatLayananKomponen::create([
            'id_layanan' => (int) $request->id_layanan,
            'komponen' => $request->komponen,
            'uraian' => $request->uraian,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Komponen layanan Samsat berhasil ditambahkan.',
            'data' => $komponen,
        ], 201);
    }

    public function show($id)
    {
        $komponen = SamsatLayananKomponen::query()
            ->leftJoin('samsat_layanan', 'samsat_layanan_komponen.id_layanan', '=', 'samsat_layanan.id')
            ->leftJoin('wilayah_samsat', 'samsat_layanan.kantor_id', '=', 'wilayah_samsat.KodeWilayah')
            ->select([
                'samsat_layanan_komponen.*',
                'samsat_layanan.jenis_layanan',
                'samsat_layanan.kantor_id',
                'wilayah_samsat.NamaUPTUP as nama_uptup',
            ])
            ->where('samsat_layanan_komponen.id', (int) $id)
            ->first();

        if (! $komponen) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data komponen layanan tidak ditemukan.',
            ], 404);
        }

        $kantorLabel = $komponen->kantor_id
            ? ($komponen->nama_uptup ?: 'UPT ID '.$komponen->kantor_id)
            : 'Umum / Semua Kantor';

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $komponen->id,
                'id_layanan' => $komponen->id_layanan,
                'jenis_layanan' => $komponen->jenis_layanan ?: '-',
                'nama_uptup' => $kantorLabel,
                'komponen' => $komponen->komponen,
                'uraian' => $komponen->uraian,
                'keterangan' => $komponen->keterangan,
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $komponen = SamsatLayananKomponen::find((int) $id);

        if (! $komponen) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data komponen layanan tidak ditemukan.',
            ], 404);
        }

        if (is_string($request->input('uraian'))) {
            $request->merge(['uraian' => HtmlContentSanitizer::sanitize($request->input('uraian'))]);
        }

        $validator = Validator::make($request->all(), [
            'id_layanan' => 'required|integer|exists:samsat_layanan,id',
            'komponen' => 'required|string|max:500',
            'uraian' => 'required|string',
            'keterangan' => 'nullable|string',
        ], [
            'id_layanan.required' => 'Layanan Samsat wajib dipilih.',
            'id_layanan.exists' => 'Layanan Samsat tidak valid.',
            'komponen.required' => 'Nama komponen layanan wajib diisi.',
            'komponen.max' => 'Nama komponen maksimal 500 karakter.',
            'uraian.required' => 'Uraian komponen wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $komponen->update([
            'id_layanan' => (int) $request->id_layanan,
            'komponen' => $request->komponen,
            'uraian' => $request->uraian,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Komponen layanan Samsat berhasil diperbarui.',
            'data' => $komponen,
        ]);
    }

    public function destroy($id)
    {
        $komponen = SamsatLayananKomponen::find((int) $id);

        if (! $komponen) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data komponen layanan tidak ditemukan.',
            ], 404);
        }

        $komponen->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Komponen layanan Samsat berhasil dihapus.',
        ]);
    }
}
