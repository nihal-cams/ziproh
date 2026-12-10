<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InsightArticle extends Model
{
    protected $fillable = [
        'insight_page_id',
        'insight_category_id',
        'page_key',
        'slug',
        'title',
        'summary',
        'lead_paragraph',
        'back_link_text',
        'back_link_url',
        'image_path',
        'image_alt',
        'image_width',
        'image_height',
        'display_date',
        'body_sections',
        'sources_heading',
        'source_links',
        'community_heading',
        'community_description',
        'community_button_text',
        'community_button_url',
        'cta_heading',
        'cta_description',
        'cta_button_text',
        'cta_button_url',
        'show_community',
        'show_cta',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'display_date' => 'date',
            'body_sections' => 'array',
            'source_links' => 'array',
            'show_community' => 'boolean',
            'show_cta' => 'boolean',
            'is_enabled' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(InsightPage::class, 'insight_page_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(InsightCategory::class, 'insight_category_id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }

    public function redirects(): HasMany
    {
        return $this->hasMany(InsightSlugRedirect::class);
    }
}
