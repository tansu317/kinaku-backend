<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AssessmentInstrument;
use App\Models\AssessmentSubmission;
use App\Models\Puskesmas;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PuskesmasDirectoryController extends Controller
{
    public function index(): JsonResponse
    {
        $facilities = Puskesmas::query()->where('is_active', true)->orderBy('code')->get();
        $counts = $this->countsByPuskesmas();

        $items = $facilities->map(function (Puskesmas $facility) use ($counts) {
            $bands = $counts[$facility->id] ?? [];

            return $this->profile($facility, $bands);
        })->values();

        $summaryBands = [];
        foreach ($counts as $bands) {
            foreach ($bands as $band => $total) {
                $summaryBands[$band] = ($summaryBands[$band] ?? 0) + $total;
            }
        }

        return response()->json([
            'data' => [
                'summary' => [
                    'puskesmas_count' => $items->count(),
                    'screening_count' => array_sum($summaryBands),
                    'bands' => $summaryBands,
                ],
                'items' => $items,
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $facility = Puskesmas::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $rows = AssessmentSubmission::query()
            ->select('assessment_instrument_id', 'band', DB::raw('count(*) as total'))
            ->where('puskesmas_id', $facility->id)
            ->groupBy('assessment_instrument_id', 'band')
            ->get();

        $instruments = AssessmentInstrument::query()->orderBy('id')->get()->map(function (AssessmentInstrument $instrument) use ($rows) {
            $related = $rows->where('assessment_instrument_id', $instrument->id);
            $bands = [];
            foreach ($related as $row) {
                $bands[$row->band] = (int) $row->total;
            }

            return [
                'slug' => $instrument->slug,
                'title' => $instrument->title,
                'screening_count' => array_sum($bands),
                'bands' => $bands,
            ];
        })->values();

        $bands = [];
        foreach ($rows as $row) {
            $bands[$row->band] = ($bands[$row->band] ?? 0) + (int) $row->total;
        }

        return response()->json([
            'data' => [
                'profile' => $this->profile($facility, $bands),
                'instruments' => $instruments,
            ],
        ]);
    }

    public function rules(): JsonResponse
    {
        $instruments = AssessmentInstrument::query()->with('rules')->orderBy('id')->get();

        return response()->json([
            'data' => $instruments->map(fn (AssessmentInstrument $instrument) => [
                'slug' => $instrument->slug,
                'title' => $instrument->title,
                'rules' => $instrument->rules->map(fn ($rule) => [
                    'band' => $rule->band,
                    'body' => $rule->body,
                ])->values(),
            ])->values(),
        ]);
    }

    /**
     * @return array<int, array<string, int>>
     */
    private function countsByPuskesmas(): array
    {
        $rows = AssessmentSubmission::query()
            ->select('puskesmas_id', 'band', DB::raw('count(*) as total'))
            ->whereNotNull('puskesmas_id')
            ->groupBy('puskesmas_id', 'band')
            ->get();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row->puskesmas_id][$row->band] = (int) $row->total;
        }

        return $counts;
    }

    /**
     * @param  array<string, int>  $bands
     * @return array<string, mixed>
     */
    private function profile(Puskesmas $facility, array $bands): array
    {
        return [
            'id' => $facility->id,
            'name' => $facility->name,
            'slug' => $facility->slug,
            'code' => $facility->code,
            'district' => $facility->district,
            'address' => $facility->address,
            'phone' => $facility->phone,
            'description' => $facility->description,
            'screening_count' => array_sum($bands),
            'bands' => $bands,
        ];
    }
}
