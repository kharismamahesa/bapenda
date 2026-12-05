<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class MaintenanceController extends Controller
{
    private const ACTIONS = [
        'clear' => 'optimize:clear',
        'cache' => 'cache:clear',
        'config' => 'config:clear',
        'config-cache' => 'config:cache',
        'route' => 'route:clear',
        'view' => 'view:clear',
        'view-cache' => 'view:cache',
        'compiled' => 'clear-compiled',
        'fix-uploads' => null,
        'logs' => null,
    ];

    public function run(Request $request, string $action)
    {
        if (! $this->tokenMatches($request)) {
            abort(403, 'Forbidden');
        }

        if (! array_key_exists($action, self::ACTIONS)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Aksi tidak dikenal.',
                'allowed' => array_keys(self::ACTIONS),
            ], 400);
        }

        if ($action === 'fix-uploads') {
            return response()->json($this->fixUploads());
        }

        if ($action === 'logs') {
            return response()->json($this->tailLogs($request));
        }

        $command = self::ACTIONS[$action];

        try {
            Artisan::call($command);
            $output = trim(Artisan::output());

            return response()->json([
                'status' => 'success',
                'action' => $action,
                'command' => $command,
                'output' => $output !== '' ? $output : 'OK',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'action' => $action,
                'command' => $command,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function tokenMatches(Request $request): bool
    {
        $expected = (string) config('app.maintenance_token');

        if ($expected === '') {
            return false;
        }

        return hash_equals($expected, (string) $request->query('token'));
    }

    private function fixUploads(): array
    {
        $base = public_path('uploads');
        $subdirs = ['berita', 'halaman', 'slider', 'regulasi'];

        if (! File::isDirectory($base)) {
            File::makeDirectory($base, 0775, true);
        }

        $directories = [];

        foreach (array_merge([$base], array_map(fn ($dir) => $base.'/'.$dir, $subdirs)) as $dir) {
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0775, true);
            }

            @chmod($dir, 0775);

            $directories[] = [
                'path' => $dir,
                'exists' => File::isDirectory($dir),
                'writable' => is_writable($dir),
            ];
        }

        $allWritable = collect($directories)->every(fn ($dir) => $dir['writable']);

        return [
            'status' => $allWritable ? 'success' : 'warning',
            'message' => $allWritable
                ? 'Semua folder upload writable.'
                : 'Ada folder upload yang tidak writable oleh PHP. Set CHMOD 777 lewat FileZilla, atau minta admin menjalankan chown.',
            'directories' => $directories,
        ];
    }

    private function tailLogs(Request $request): array
    {
        $path = storage_path('logs/laravel.log');

        if (! File::exists($path)) {
            return [
                'status' => 'warning',
                'message' => 'File log belum ada.',
                'path' => $path,
            ];
        }

        $content = @file_get_contents($path);

        if ($content === false) {
            return [
                'status' => 'error',
                'message' => 'Log tidak bisa dibaca (permission).',
                'path' => $path,
            ];
        }

        $lines = (int) $request->query('lines', 150);
        $lines = max(10, min(500, $lines));

        $all = preg_split('/\r\n|\r|\n/', rtrim($content));
        $filter = trim((string) $request->query('filter', ''));

        if ($filter !== '') {
            $all = array_values(array_filter($all, fn ($line) => stripos($line, $filter) !== false));
        }

        $tail = array_slice($all, -$lines);

        return [
            'status' => 'success',
            'path' => $path,
            'size' => File::size($path),
            'lines' => count($tail),
            'log' => implode(PHP_EOL, $tail),
        ];
    }
}
