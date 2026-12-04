<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ZiprohWayPage extends Model
{
    protected $fillable = [
        'page_key', 'hero_title', 'hero_image_path', 'hero_accessible_label', 'intro_heading',
        'intro_paragraph_1', 'intro_paragraph_2', 'journey_heading', 'journey_description',
        'feel_heading', 'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function journeySteps(): HasMany
    {
        return $this->hasMany(ZiprohWayJourneyStep::class)->orderBy('display_order')->orderBy('id');
    }

    public function feelCards(): HasMany
    {
        return $this->hasMany(ZiprohWayFeelCard::class)->orderBy('display_order')->orderBy('id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
