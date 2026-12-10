<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InsightPage extends Model
{
    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_image_path',
        'hero_accessible_label',
        'intro_heading',
        'intro_description',
        'filter_all_label',
        'filter_accessible_label',
        'empty_message',
        'read_more_label',
        'community_button_text',
        'community_button_url',
        'cta_heading',
        'cta_description',
        'cta_button_text',
        'cta_button_url',
        'show_intro',
        'show_filters',
        'show_community',
        'show_cta',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'show_intro' => 'boolean',
            'show_filters' => 'boolean',
            'show_community' => 'boolean',
            'show_cta' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(InsightArticle::class)->orderBy('display_order')->orderBy('id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
