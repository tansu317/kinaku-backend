<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentInstrument extends Model
{
    protected $fillable = ['slug', 'title', 'description'];

    public function questions(): HasMany
    {
        return $this->hasMany(AssessmentQuestion::class)->orderBy('position');
    }

    public function rules(): HasMany
    {
        return $this->hasMany(RecommendationRule::class);
    }
}
