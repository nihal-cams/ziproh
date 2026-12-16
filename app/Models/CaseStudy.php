<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CaseStudy extends Model
{
    public const ICONS = ['check', 'trend', 'clock', 'shield', 'star', 'heart', 'branches', 'identity', 'award', 'calendar'];

    protected $fillable = [
        'case_study_page_id',
        'page_key',
        'slug',
        'listing_anchor',
        'title',
        'category_label',
        'summary',
        'image_path',
        'image_alt',
        'highlights',
        'back_link_text',
        'back_link_url',
        'position_heading',
        'position_description',
        'action_heading',
        'action_description',
        'outcome_heading',
        'outcome_description',
        'challenge_heading',
        'challenge_description',
        'challenge_button_text',
        'challenge_button_url',
        'cta_heading',
        'cta_description',
        'cta_button_text',
        'cta_button_url',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return ['highlights' => 'array', 'is_enabled' => 'boolean'];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(CaseStudyPage::class, 'case_study_page_id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }

    public function redirects(): HasMany
    {
        return $this->hasMany(CaseStudySlugRedirect::class);
    }
}
