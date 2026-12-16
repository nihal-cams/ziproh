<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseStudySlugRedirect extends Model
{
    protected $fillable = [
        'case_study_id',
        'slug',
    ];

    public function study(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class, 'case_study_id');
    }
}
