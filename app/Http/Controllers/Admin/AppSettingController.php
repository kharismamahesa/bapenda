<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class AppSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function index()
    {
        return view('admin.app_setting.index');
    }

    public function data(Request $request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $requestedLength = (int) $request->input('length', 10);
        $length = $requestedLength < 0 ? 100 : min(100, max(1, $requestedLength));
        $search = $request->input('search.value');

        $query = AppSetting::query();
        $recordsTotal = AppSetting::count();

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('key', 'like', "%{$search}%")
                    ->orWhere('value', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $query->count();

        $columns = [
            0 => 'id',
            1 => 'key',
            2 => 'value',
            3 => 'description',
            4 => 'updated_at',
        ];

        if ($request->filled('order.0.column')) {
            $orderColumnIndex = (int) $request->input('order.0.column');
            $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            if ($orderColumnIndex > 0 && isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->orderBy('id', 'desc');
            }
        } else {
            $query->orderBy('id', 'desc');
        }

        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $items = $query->get();
        $data = [];
        $no = $start + 1;

        foreach ($items as $item) {
            $data[] = [
                'no' => $no++,
                'key' => '<code class="fw-semibold">'.e($item->key).'</code>',
                'value' => '<span class="text-break">'.e((string) $item->value).'</span>',
                'description' => e((string) ($item->description ?? '-')),
                'updated_at' => $item->updated_at ? $item->updated_at->format('d M Y, H:i') : '-',
                'aksi' => '
                    <div class="table-action-buttons">
                        <button type="button" class="btn btn-primary btn-icon-action btn-edit" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit setting" aria-label="Edit setting">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-icon-action btn-delete" data-id="'.$item->id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus setting" aria-label="Hapus setting">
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
            'key' => 'required|string|max:100|regex:/^[A-Z0-9_]+$/|unique:app_settings,key',
            'value' => 'nullable|string',
            'description' => 'nullable|string|max:255',
        ], [
            'key.required' => 'Key wajib diisi.',
            'key.regex' => 'Key hanya boleh huruf kapital, angka, dan underscore.',
            'key.unique' => 'Key sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $setting = AppSetting::create($validator->validated());
        Cache::forget('app_setting:'.$setting->key);

        return response()->json([
            'status' => 'success',
            'message' => 'Setting berhasil ditambahkan.',
            'data' => $setting,
        ]);
    }

    public function show(string $id)
    {
        $setting = AppSetting::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $setting,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $setting = AppSetting::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:100|regex:/^[A-Z0-9_]+$/|unique:app_settings,key,'.$setting->id,
            'value' => 'nullable|string',
            'description' => 'nullable|string|max:255',
        ], [
            'key.required' => 'Key wajib diisi.',
            'key.regex' => 'Key hanya boleh huruf kapital, angka, dan underscore.',
            'key.unique' => 'Key sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal, silakan periksa inputan Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $oldKey = $setting->key;
        $setting->update($validator->validated());
        Cache::forget('app_setting:'.$oldKey);
        Cache::forget('app_setting:'.$setting->key);

        return response()->json([
            'status' => 'success',
            'message' => 'Setting berhasil diperbarui.',
            'data' => $setting,
        ]);
    }

    public function destroy(string $id)
    {
        $setting = AppSetting::findOrFail($id);
        $key = $setting->key;
        $setting->delete();
        Cache::forget('app_setting:'.$key);

        return response()->json([
            'status' => 'success',
            'message' => 'Setting berhasil dihapus.',
        ]);
    }
}
