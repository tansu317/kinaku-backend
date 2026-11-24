<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssessmentRequest;
use App\Http\Resources\AssessmentInstrumentResource;
use App\Http\Resources\AssessmentSubmissionResource;
use App\Models\AssessmentInstrument;
use App\Models\AssessmentSubmission;
use App\Services\AssessmentScoringService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssessmentController extends Controller
{
    public function __construct(private readonly AssessmentScoringService $scoring) {}

    public function index(): AnonymousResourceCollection
    {
        $items = AssessmentInstrument::query()->with('questions')->orderBy('id')->get();

        return AssessmentInstrumentResource::collection($items);
    }

    public function show(string $slug): AssessmentInstrumentResource
    {
        $instrument = AssessmentInstrument::query()->with('questions')->where('slug', $slug)->firstOrFail();

        return new AssessmentInstrumentResource($instrument);
    }

    public function store(StoreAssessmentRequest $request): AssessmentSubmissionResource
    {
        $instrument = AssessmentInstrument::query()
            ->with(['questions', 'rules'])
            ->where('slug', $request->string('instrument'))
            ->firstOrFail();

        $answers = $request->input('answers');
        $questions = $instrument->questions->sortBy('position')->values();

        if (count($answers) !== $questions->count()) {
            throw ValidationException::withMessages([
                'answers' => 'Jumlah jawaban tidak sesuai dengan pertanyaan.',
            ]);
        }

        $yesCount = collect($answers)->filter(fn (string $answer) => $answer === 'yes')->count();
        $score = $this->scoring->score($instrument->slug, $yesCount);
        $rule = $instrument->rules->firstWhere('band', $score['band']);
        $user = $request->user();
        $puskesmasId = $user?->role === 'puskesmas_admin' && $user->puskesmas_id
            ? $user->puskesmas_id
            : $request->integer('puskesmas_id');

        $submission = DB::transaction(function () use ($instrument, $questions, $answers, $request, $yesCount, $score, $rule, $user, $puskesmasId) {
            $submission = AssessmentSubmission::query()->create([
                'assessment_instrument_id' => $instrument->id,
                'puskesmas_id' => $puskesmasId,
                'user_id' => $user?->id,
                'patient_name' => $request->input('patient_name'),
                'patient_code' => $request->input('patient_code'),
                'yes_count' => $yesCount,
                'band' => $score['band'],
                'explanation' => $score['explanation'],
                'recommendation' => $rule?->body,
            ]);

            foreach ($questions as $index => $question) {
                $submission->answers()->create([
                    'assessment_question_id' => $question->id,
                    'answer' => $answers[$index],
                ]);
            }

            return $submission;
        });

        return new AssessmentSubmissionResource($submission->load('instrument'));
    }
}
