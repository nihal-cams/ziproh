<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServicePage extends Model
{
    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_image_path',
        'hero_accessible_label',
        'enquiry_button_text',
        'enquiry_button_url',
        'cta_heading',
        'cta_description',
        'cta_button_text',
        'cta_button_url',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopeForPageKey(Builder $query, string $pageKey): Builder
    {
        return $query->where('page_key', $pageKey)->whereIn('page_key', array_keys(config('offer_services')));
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ServiceSection::class)->orderBy('display_order')->orderBy('id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(AcademyCourse::class)->orderBy('display_order')->orderBy('id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
