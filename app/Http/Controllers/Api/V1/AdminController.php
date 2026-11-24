<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssessmentSubmissionResource;
use App\Http\Resources\PuskesmasResource;
use App\Models\AssessmentSubmission;
use App\Models\Puskesmas;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminController extends Controller
{
    public function submissions(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', AssessmentSubmission::class);

        $items = AssessmentSubmission::query()
            ->with('instrument')
            ->visibleTo($request->user())
            ->latest()
            ->limit(100)
            ->get();

        return AssessmentSubmissionResource::collection($items);
    }

    public function puskesmas(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Puskesmas::class);

        return PuskesmasResource::collection(Puskesmas::query()->orderBy('code')->get());
    }
}
