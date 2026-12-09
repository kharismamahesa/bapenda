<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SamsatLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SamsatLayananController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function index()
    {
        $kantorList = DB::table('wilayah_samsat')
            ->select('KodeWilayah', 'NamaUPTUP')
            ->orderBy('NamaUPTUP')
            ->get();

        return view('admin.samsat_layanan.index', compact('kantorList'));
    }

    public function data(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $requestedLength = (int) $request->input('length', 10);
        $length = $requestedLength < 0 ? 100 : min(100, max(1, $requestedLength));
        $searchValue = $request->input('search.value', '');
        $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 100) : '';
        $kantorFilter = $request->input('kantor_filter');

        $recordsTotal = SamsatLayanan::count();

        $query = SamsatLayanan::query()
            ->leftJoin('wilayah_samsat', 'samsat_layanan.kantor_id', '=', 'wilayah_samsat.KodeWilayah')
            ->select([
                'samsat_layanan.*',
                'wilayah_samsat.NamaUPTUP as nama_uptup',
            ])
            ->withCount('komponen');

        if ($kantorFilter !== null && $kantorFilter !== '' && $kantorFilter !== 'all') {
            if ($kantorFilter === 'null') {
                $query->whereNull('samsat_layanan.kantor_id');
            } else {
                $query->where('samsat_layanan.kantor_id', (int) $kantorFilter);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('samsat_layanan.jenis_layanan', 'like', "%{$search}%")
                    ->orWhere('samsat_layanan.keterangan', 'like', "%{$search}%")
                    ->orWhere('wilayah_samsat.NamaUPTUP', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count('samsat_layanan.id');

        $columns = [
            0 => 'samsat_layanan.id',
            1 => 'samsat_layanan.jenis_layanan',
            2 => 'wilayah_samsat.NamaUPTUP',
            3 => 'komponen_count',
        ];

        if ($request->filled('order.0.column')) {
            $orderColumnIndex = (int) $request->input('order.0.column');
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColumnIndex > 0 && isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
                if ($columns[$orderColumnIndex] !== 'samsat_layanan.id') {
                    $query->orderByDesc('samsat_layanan.id');
                }
            } else {
                $query->orderByDesc('samsat_layanan.id');
            }
        } else {
            $query->orderByDesc('samsat_layanan.id');
        }

        $items = $query->skip($start)->take($length)->get();

        $data = [];
        $no = $start + 1;
        foreach ($items as $item) {
            $kantorLabel = $item->kantor_id
                ? ($item->nama_uptup ?: 'UPT ID '.$item->kantor_id)
                : 'Umum / Semua Kantor';

            $kantorBadgeClass = $item->kantor_id
                ? 'bg-info-subtle text-info-emphasis border-info-subtle'
                : 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle';

            $komponenUrl = route('admin.samsat-layanan-komponen.index', ['layanan_id' => $item->id]);

            $data[] = [
                'no' => $no++,
                'id' => $item->id,
                'jenis_layanan' => '
                    <div>
                        <div class="fw-semibold text-dark">'.e($item->jenis_layanan).'</div>
                        <small class="text-muted">'.e($item->keterangan ?: '-').'</small>
                    </div>
                ',
                'kantor' => '<span class="badge '.$kantorBadgeClass.' border px-2.5 py-1 text-wrap text-start">'.e($kantorLabel).'</span>',
                'komponen_count' => '<a href="'.$komponenUrl.'" class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-2.5 py-1 text-decoration-none">'.$item->komponen_count.' Komponen</a>',
                'aksi' => '
                    <div class="table-action-buttons">
                        <a href="'.$komponenUrl.'" class="btn btn-success btn-icon-action" data-bs-toggle="tooltip" data-bs-placement="top" title="Kelola komponen layanan" aria-label="Kelola komponen layanan">
                            <i class="bi bi-list-check"></i>
                        </a>
                        <button type="button" class="btn btn-info btn-icon-action btn-view" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat detail & komponen" aria-label="Lihat detail & komponen">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-primary btn-icon-action btn-edit" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit layanan" aria-label="Edit layanan">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-icon-action btn-delete" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus layanan" aria-label="Hapus layanan">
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
            'jenis_layanan' => 'required|string|max:255',
            'kantor_id' => 'nullable|integer|exists:wilayah_samsat,KodeWilayah',
            'keterangan' => 'nullable|string',
        ], [
            'jenis_layanan.required' => 'Nama jenis layanan wajib diisi.',
            'jenis_layanan.max' => 'Nama jenis layanan maksimal 255 karakter.',
            'kantor_id.exists' => 'Kantor UPT tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $layanan = SamsatLayanan::create([
            'jenis_layanan' => $request->jenis_layanan,
            'kantor_id' => $request->filled('kantor_id') ? (int) $request->kantor_id : null,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan Samsat berhasil ditambahkan.',
            'data' => $layanan,
        ], 201);
    }

    public function show($id)
    {
        $layanan = SamsatLayanan::with(['komponen' => fn ($q) => $q->orderBy('id')])
            ->leftJoin('wilayah_samsat', 'samsat_layanan.kantor_id', '=', 'wilayah_samsat.KodeWilayah')
            ->select([
                'samsat_layanan.*',
                'wilayah_samsat.NamaUPTUP as nama_uptup',
            ])
            ->where('samsat_layanan.id', (int) $id)
            ->first();

        if (! $layanan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data layanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $layanan->id,
                'jenis_layanan' => $layanan->jenis_layanan,
                'kantor_id' => $layanan->kantor_id ? (string) $layanan->kantor_id : '',
                'nama_uptup' => $layanan->kantor_id
                    ? ($layanan->nama_uptup ?: 'UPT ID '.$layanan->kantor_id)
                    : 'Umum / Semua Kantor',
                'keterangan' => $layanan->keterangan,
                'komponen' => $layanan->komponen->map(fn ($k) => [
                    'id' => $k->id,
                    'komponen' => $k->komponen,
                    'uraian' => $k->uraian,
                    'keterangan' => $k->keterangan,
                ]),
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $layanan = SamsatLayanan::find((int) $id);

        if (! $layanan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data layanan tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'jenis_layanan' => 'required|string|max:255',
            'kantor_id' => 'nullable|integer|exists:wilayah_samsat,KodeWilayah',
            'keterangan' => 'nullable|string',
        ], [
            'jenis_layanan.required' => 'Nama jenis layanan wajib diisi.',
            'jenis_layanan.max' => 'Nama jenis layanan maksimal 255 karakter.',
            'kantor_id.exists' => 'Kantor UPT tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $layanan->update([
            'jenis_layanan' => $request->jenis_layanan,
            'kantor_id' => $request->filled('kantor_id') ? (int) $request->kantor_id : null,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan Samsat berhasil diperbarui.',
            'data' => $layanan,
        ]);
    }

    public function destroy($id)
    {
        $layanan = SamsatLayanan::find((int) $id);

        if (! $layanan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data layanan tidak ditemukan.',
            ], 404);
        }

        DB::transaction(function () use ($layanan) {
            $layanan->komponen()->delete();
            $layanan->delete();
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan Samsat beserta komponennya berhasil dihapus.',
        ]);
    }
}
