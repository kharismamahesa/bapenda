<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SamsatBerita;
use App\Support\HtmlContentSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SamsatBeritaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();
        $isUptup = $user->role === 'uptup';

        if (! $user->hasSamsatWebsiteAccess()) {
            abort(403);
        }

        $officeRow = $isUptup && $user->id_uptup
            ? DB::table('wilayah_samsat')
                ->select('Status', 'NamaUPTUP')
                ->where('KodeWilayah', $user->id_uptup)
                ->first()
            : null;
        $officeName = $officeRow
            ? $this->formatKantorLabel($officeRow->Status, $officeRow->NamaUPTUP, (int) $user->id_uptup)
            : null;

        $kantorList = $isSuperAdmin
            ? DB::table('wilayah_samsat')
                ->select('KodeWilayah', 'Status', 'NamaUPTUP')
                ->orderBy('NamaUPTUP')
                ->get()
                ->map(function ($kantor) {
                    $kantor->label = $this->formatKantorLabel($kantor->Status, $kantor->NamaUPTUP, (int) $kantor->KodeWilayah);

                    return $kantor;
                })
            : collect();

        $defaultAuthor = Str::limit((string) ($user->name ?: 'Admin UPT'), 20, '');

        return view('admin.samsat_berita.index', [
            'isSuperAdmin' => $isSuperAdmin,
            'isUptup' => $isUptup,
            'officeName' => $officeName,
            'kantorList' => $kantorList,
            'defaultAuthor' => $defaultAuthor,
            'hasValidOffice' => $isSuperAdmin || (bool) $user->id_uptup,
        ]);
    }

    public function data(Request $request)
    {
        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();
        $isUptup = $user->role === 'uptup';

        if (! $user->hasSamsatWebsiteAccess()) {
            abort(403);
        }

        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $requestedLength = (int) $request->input('length', 10);
        $length = $requestedLength < 0 ? 100 : min(100, max(1, $requestedLength));
        $searchValue = $request->input('search.value', '');
        $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 100) : '';
        $kantorFilter = $request->input('kantor_filter');
        $statusFilter = $request->input('status_filter');

        $baseQuery = $this->visibleBerita();
        $recordsTotal = (clone $baseQuery)->count();

        $query = $this->visibleBerita()
            ->leftJoin('wilayah_samsat', 'samsat_berita.kantor_id', '=', 'wilayah_samsat.KodeWilayah')
            ->select([
                'samsat_berita.*',
                'wilayah_samsat.Status as status_uptup',
                'wilayah_samsat.NamaUPTUP as nama_uptup',
            ]);

        if ($isSuperAdmin && $kantorFilter !== null && $kantorFilter !== '' && $kantorFilter !== 'all') {
            $query->where('samsat_berita.kantor_id', (int) $kantorFilter);
        }

        if ($statusFilter !== null && $statusFilter !== '' && $statusFilter !== 'all') {
            $query->where('samsat_berita.status', (int) $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('samsat_berita.judul', 'like', "%{$search}%")
                    ->orWhere('samsat_berita.berita', 'like', "%{$search}%")
                    ->orWhere('samsat_berita.author', 'like', "%{$search}%")
                    ->orWhere('wilayah_samsat.Status', 'like', "%{$search}%")
                    ->orWhere('wilayah_samsat.NamaUPTUP', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count('samsat_berita.id');

        $columns = [
            0 => 'samsat_berita.id',
            1 => 'samsat_berita.judul',
            2 => 'wilayah_samsat.NamaUPTUP',
            3 => 'samsat_berita.author',
            4 => 'samsat_berita.created_date',
            5 => 'samsat_berita.status',
        ];

        if ($request->filled('order.0.column')) {
            $orderColumnIndex = (int) $request->input('order.0.column');
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            if ($orderColumnIndex > 0 && isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
                if ($columns[$orderColumnIndex] !== 'samsat_berita.id') {
                    $query->orderByDesc('samsat_berita.id');
                }
            } else {
                $query->orderByDesc('samsat_berita.created_date')->orderByDesc('samsat_berita.id');
            }
        } else {
            $query->orderByDesc('samsat_berita.created_date')->orderByDesc('samsat_berita.id');
        }

        $items = $query->skip($start)->take($length)->get();

        $data = [];
        $no = $start + 1;
        foreach ($items as $item) {
            $officeLabel = $this->formatKantorLabel($item->status_uptup, $item->nama_uptup, $item->kantor_id);
            $tgl = $item->created_date ? $item->created_date->format('d M Y, H:i') : '-';
            $statusBadge = (int) $item->status === 1
                ? '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-2.5 py-1">Publish</span>'
                : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1">Draft</span>';

            $actions = '<div class="table-action-buttons">';
            $actions .= '<button type="button" class="btn btn-info btn-icon-action btn-view" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat detail" aria-label="Lihat detail"><i class="bi bi-eye"></i></button>';
            if ($isUptup) {
                $actions .= '<button type="button" class="btn btn-primary btn-icon-action btn-edit" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit berita" aria-label="Edit berita"><i class="bi bi-pencil"></i></button>';
            }
            $actions .= '<button type="button" class="btn btn-danger btn-icon-action btn-delete" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus berita" aria-label="Hapus berita"><i class="bi bi-trash3"></i></button>';
            $actions .= '</div>';

            $data[] = [
                'no' => $no++,
                'id' => $item->id,
                'judul' => '
                    <div class="d-flex align-items-center gap-3">
                        <img src="'.e($item->cover_url).'" alt="'.e($item->judul).'" class="rounded-2 border flex-shrink-0" style="width: 44px; height: 44px; object-fit: cover;" onerror="this.onerror=null;this.src=\''.asset('images/no-image.svg').'\'">
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 320px;" title="'.e($item->judul).'">'.e($item->judul).'</div>
                            <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">/'.e($item->link).'</small>
                        </div>
                    </div>
                ',
                'kantor' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2.5 py-1 text-wrap text-start">'.e($officeLabel).'</span>',
                'author' => '<span class="text-dark small">'.e($item->author ?: '-').'</span>',
                'tanggal' => '<span class="text-muted small">'.$tgl.'</span>',
                'status' => $statusBadge,
                'aksi' => $actions,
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
        $user = auth()->user();
        if (! $user->hasSamsatWebsiteAccess() || $user->role !== 'uptup' || ! $user->id_uptup) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Anda tidak memiliki akses untuk menambah berita Samsat.',
            ], 403);
        }

        if (is_string($request->input('berita'))) {
            $request->merge(['berita' => HtmlContentSanitizer::sanitize($request->input('berita'))]);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:100',
            'berita' => 'required|string',
            'author' => 'required|string|max:20',
            'status' => 'required|in:0,1',
            'created_date' => 'nullable|date',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'judul.max' => 'Judul berita maksimal 100 karakter.',
            'berita.required' => 'Konten/isi berita wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'author.max' => 'Nama penulis maksimal 20 karakter.',
            'status.required' => 'Status berita wajib ditentukan.',
            'created_date.date' => 'Tanggal berita tidak valid.',
            'cover.image' => 'File harus berupa gambar.',
            'cover.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'cover.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $kantorId = (int) $user->id_uptup;
        $coverName = '';

        if ($request->hasFile('cover')) {
            $coverName = $this->uploadCover($request->file('cover'));
        }

        $slug = $this->generateUniqueLink($request->judul, $kantorId);

        $berita = SamsatBerita::create([
            'judul' => $request->judul,
            'link' => $slug,
            'berita' => $request->berita,
            'cover' => $coverName,
            'author' => $request->author,
            'created_date' => $request->filled('created_date')
                ? date('Y-m-d H:i:s', strtotime($request->created_date))
                : now(),
            'created_id' => $user->id,
            'kantor_id' => $kantorId,
            'status' => (int) $request->status,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Berita Samsat berhasil disimpan.',
            'data' => $berita,
        ], 201);
    }

    public function show($id)
    {
        $user = auth()->user();
        if (! $user->hasSamsatWebsiteAccess()) {
            abort(403);
        }

        $berita = $this->visibleBerita()
            ->leftJoin('wilayah_samsat', 'samsat_berita.kantor_id', '=', 'wilayah_samsat.KodeWilayah')
            ->select([
                'samsat_berita.*',
                'wilayah_samsat.Status as status_uptup',
                'wilayah_samsat.NamaUPTUP as nama_uptup',
            ])
            ->where('samsat_berita.id', (int) $id)
            ->first();

        if (! $berita) {
            return response()->json([
                'status' => 'error',
                'message' => 'Berita tidak ditemukan atau tidak sesuai kantor Anda.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $berita->id,
                'judul' => $berita->judul,
                'link' => $berita->link,
                'berita' => $berita->berita,
                'author' => $berita->author,
                'kantor_id' => $berita->kantor_id,
                'nama_uptup' => $this->formatKantorLabel($berita->status_uptup, $berita->nama_uptup, $berita->kantor_id),
                'status' => (string) $berita->status,
                'created_date' => $berita->created_date ? $berita->created_date->format('d F Y, H:i') : '-',
                'created_date_raw' => $berita->created_date ? $berita->created_date->format('Y-m-d\TH:i') : '',
                'cover_url' => $berita->cover_url,
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if (! $user->hasSamsatWebsiteAccess() || $user->role !== 'uptup' || ! $user->id_uptup) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Anda tidak memiliki akses untuk mengubah berita Samsat.',
            ], 403);
        }

        $berita = $this->visibleBerita()->where('id', (int) $id)->first();

        if (! $berita) {
            return response()->json([
                'status' => 'error',
                'message' => 'Berita tidak ditemukan atau bukan milik kantor Anda.',
            ], 404);
        }

        if (is_string($request->input('berita'))) {
            $request->merge(['berita' => HtmlContentSanitizer::sanitize($request->input('berita'))]);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:100',
            'berita' => 'required|string',
            'author' => 'required|string|max:20',
            'status' => 'required|in:0,1',
            'created_date' => 'nullable|date',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'judul.max' => 'Judul berita maksimal 100 karakter.',
            'berita.required' => 'Konten/isi berita wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'author.max' => 'Nama penulis maksimal 20 karakter.',
            'status.required' => 'Status berita wajib ditentukan.',
            'created_date.date' => 'Tanggal berita tidak valid.',
            'cover.image' => 'File harus berupa gambar.',
            'cover.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'cover.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $coverName = $berita->cover ?? '';

        if ($request->hasFile('cover')) {
            $this->deleteCoverFile($berita->cover);
            $coverName = $this->uploadCover($request->file('cover'));
        }

        $slug = $berita->link;
        if ($request->judul !== $berita->judul || empty($slug)) {
            $slug = $this->generateUniqueLink($request->judul, (int) $berita->kantor_id, $berita->id);
        }

        $berita->update([
            'judul' => $request->judul,
            'link' => $slug,
            'berita' => $request->berita,
            'cover' => $coverName,
            'author' => $request->author,
            'status' => (int) $request->status,
            'created_date' => $request->filled('created_date')
                ? date('Y-m-d H:i:s', strtotime($request->created_date))
                : $berita->created_date,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Berita Samsat berhasil diperbarui.',
            'data' => $berita,
        ]);
    }

    public function destroy($id)
    {
        $user = auth()->user();
        if (! $user->hasSamsatWebsiteAccess()) {
            abort(403);
        }

        $berita = $this->visibleBerita()->where('id', (int) $id)->first();

        if (! $berita) {
            return response()->json([
                'status' => 'error',
                'message' => 'Berita tidak ditemukan atau bukan milik kantor Anda.',
            ], 404);
        }

        try {
            $this->deleteCoverFile($berita->cover);
            $berita->delete();
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus berita: '.$e->getMessage(),
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berita Samsat berhasil dihapus.',
        ]);
    }

    private function visibleBerita(): Builder
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return SamsatBerita::query();
        }

        if ($user->role === 'uptup' && $user->id_uptup) {
            return SamsatBerita::query()->where('samsat_berita.kantor_id', (int) $user->id_uptup);
        }

        return SamsatBerita::query()->whereRaw('1 = 0');
    }

    private function formatKantorLabel(?string $status, ?string $namaUptup, ?int $kantorId = null): string
    {
        $status = trim((string) $status);
        $nama = trim((string) $namaUptup);

        if ($nama === '') {
            return $kantorId ? 'UPT ID '.$kantorId : '-';
        }

        return $status !== '' ? $status.' '.$nama : $nama;
    }

    private function generateUniqueLink(string $judul, int $kantorId, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        if ($base === '') {
            $base = 'berita-samsat';
        }

        $slug = Str::limit($base, 100, '');
        $count = 1;

        while (SamsatBerita::where('kantor_id', $kantorId)
            ->where('link', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $suffix = '-'.$count;
            $slug = Str::limit($base, 100 - strlen($suffix), '').$suffix;
            $count++;
        }

        return $slug;
    }

    private function uploadCover($file): string
    {
        $extension = strtolower($file->extension() ?: 'jpg');
        $filename = md5(time().'_'.rand(1000, 9999)).'.'.$extension;
        $destination = public_path('uploads/samsat-berita');

        if (! File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $file->move($destination, $filename);

        return $filename;
    }

    private function deleteCoverFile(?string $cover): void
    {
        if (! $cover || preg_match('/^https?:\/\//i', $cover)) {
            return;
        }

        $relative = ltrim(str_replace('\\', '/', $cover), '/');
        foreach ([$relative, 'uploads/samsat-berita/'.$relative, 'uploads/berita/'.$relative] as $candidate) {
            $fullPath = public_path($candidate);
            if (File::exists($fullPath) && File::isFile($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
