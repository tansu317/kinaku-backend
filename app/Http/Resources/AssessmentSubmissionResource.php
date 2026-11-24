<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentSubmissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'instrument' => $this->instrument?->title,
            'patient_name' => $this->patient_name,
            'patient_code' => $this->patient_code,
            'yes_count' => $this->yes_count,
            'band' => $this->band,
            'explanation' => $this->explanation,
            'recommendation' => $this->recommendation,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
