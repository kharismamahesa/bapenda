<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SurveiApiController extends Controller
{
    private const QUESTION_FIELDS = [
        'tanya1', 'tanya2', 'tanya3', 'tanya4', 'tanya5', 'tanya6', 'tanya7', 'tanya8', 'tanya9',
        'tanya21', 'tanya22', 'tanya23', 'tanya24', 'tanya25',
    ];

    public function scores(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
            'id_uptup' => ['nullable', 'string', 'max:10'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter tidak valid. Format tanggal harus YYYY-MM-DD dan id_uptup maksimal 10 karakter.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $startDate = $validated['start_date'] ?? now()->startOfYear()->toDateString();
        $endDate = $validated['end_date'] ?? today()->toDateString();
        $endExclusive = Carbon::parse($endDate)->addDay()->toDateString();
        $idUptup = isset($validated['id_uptup']) && trim((string) $validated['id_uptup']) !== ''
            ? trim((string) $validated['id_uptup'])
            : null;

        if (Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
            return response()->json([
                'success' => false,
                'message' => 'Tanggal mulai tidak boleh melewati tanggal akhir.',
            ], 422);
        }

        $baseQuery = fn () => DB::table('survei')
            ->where('created_date', '>=', $startDate)
            ->where('created_date', '<', $endExclusive)
            ->whereNull('spam_flagged_at')
            ->when($idUptup !== null, fn ($query) => $query->where('id_uptup', $idUptup));

        $averages = collect(self::QUESTION_FIELDS)
            ->map(fn (string $field) => "AVG(`{$field}`) AS `{$field}`")
            ->implode(', ');
        $result = $baseQuery()
            ->selectRaw('COUNT(*) AS jumlah_responden, '.$averages)
            ->first();

        $questionAverages = collect(self::QUESTION_FIELDS)
            ->map(fn (string $field) => $result->{$field} !== null ? (float) $result->{$field} : null);
        $skmScore = $questionAverages->take(9)->filter(fn ($score) => $score !== null)->avg();
        $sakScore = $questionAverages->slice(9)->filter(fn ($score) => $score !== null)->avg();
        $ikmValue = $skmScore !== null ? round($skmScore * 25, 2) : null;

        $quality = match (true) {
            $ikmValue === null => null,
            $ikmValue <= 43.75 => ['grade' => 'D', 'performance' => 'Tidak baik'],
            $ikmValue <= 62.50 => ['grade' => 'C', 'performance' => 'Kurang baik'],
            $ikmValue <= 81.25 => ['grade' => 'B', 'performance' => 'Baik'],
            default => ['grade' => 'A', 'performance' => 'Sangat baik'],
        };
        $sakValue = $sakScore !== null ? round($sakScore * 25, 2) : null;
        $sakQuality = match (true) {
            $sakValue === null => null,
            $sakValue <= 43.75 => ['grade' => 'D', 'performance' => 'Tidak baik'],
            $sakValue <= 62.50 => ['grade' => 'C', 'performance' => 'Kurang baik'],
            $sakValue <= 81.25 => ['grade' => 'B', 'performance' => 'Baik'],
            default => ['grade' => 'A', 'performance' => 'Sangat baik'],
        };

        $genderCounts = $baseQuery()
            ->select('jenis_kelamin')
            ->selectRaw('COUNT(*) AS jumlah')
            ->groupBy('jenis_kelamin')
            ->pluck('jumlah', 'jenis_kelamin');

        $ageCounts = $baseQuery()
            ->whereNotNull('usia')
            ->selectRaw("CASE WHEN usia <= 17 THEN '0-17' WHEN usia <= 35 THEN '18-35' WHEN usia <= 55 THEN '36-55' ELSE '56+' END AS rentang_usia")
            ->selectRaw('COUNT(*) AS jumlah')
            ->groupBy('rentang_usia')
            ->pluck('jumlah', 'rentang_usia');

        $educationCounts = $baseQuery()
            ->selectRaw("COALESCE(NULLIF(TRIM(TRAILING CHAR(39) FROM TRIM(pendidikan)), ''), 'Tidak diisi') AS label")
            ->selectRaw('COUNT(*) AS jumlah')
            ->groupBy('label')
            ->orderByDesc('jumlah')
            ->get()
            ->map(fn ($row) => [
                'pendidikan' => $row->label,
                'jumlah' => (int) $row->jumlah,
            ])
            ->values();

        $occupationCounts = $baseQuery()
            ->selectRaw("COALESCE(NULLIF(TRIM(TRAILING CHAR(39) FROM TRIM(pekerjaan)), ''), 'Tidak diisi') AS label")
            ->selectRaw('COUNT(*) AS jumlah')
            ->groupBy('label')
            ->orderByDesc('jumlah')
            ->get()
            ->map(fn ($row) => [
                'pekerjaan' => $row->label,
                'jumlah' => (int) $row->jumlah,
            ])
            ->values();

        return response()->json([
            'success' => true,
            'id_uptup' => $idUptup,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'respondents' => (int) $result->jumlah_responden,
            'skm' => [
                'average_score' => $skmScore !== null ? round($skmScore, 2) : null,
                'ikm_value' => $ikmValue,
                'quality' => $quality,
                'conversion_factor' => 25,
                'question_averages' => $questionAverages->take(9)->map(fn ($v) => $v !== null ? round($v, 2) : null)->values(),
            ],
            'sak' => [
                'average_score' => $sakScore !== null ? round($sakScore, 2) : null,
                'converted_value' => $sakValue,
                'quality' => $sakQuality,
                'conversion_factor' => 25,
                'question_averages' => $questionAverages->slice(9)->map(fn ($v) => $v !== null ? round($v, 2) : null)->values(),
            ],
            'demographics' => [
                'jenis_kelamin' => [
                    'L' => (int) ($genderCounts['L'] ?? 0),
                    'P' => (int) ($genderCounts['P'] ?? 0),
                ],
                'usia' => [
                    '0-17' => (int) ($ageCounts['0-17'] ?? 0),
                    '18-35' => (int) ($ageCounts['18-35'] ?? 0),
                    '36-55' => (int) ($ageCounts['36-55'] ?? 0),
                    '56+' => (int) ($ageCounts['56+'] ?? 0),
                ],
                'pendidikan' => $educationCounts,
                'pekerjaan' => $occupationCounts,
            ],
        ]);
    }
}
