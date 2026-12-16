<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeCaseStudy extends Model
{
    protected $fillable = [
        'home_page_id',
        'case_study_id',
        'number_label',
        'button_text',
        'style_variant',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'display_order' => 'integer'];
    }

    public function study(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class, 'case_study_id');
    }

    public function homePage(): BelongsTo
    {
        return $this->belongsTo(HomePage::class);
    }
}
