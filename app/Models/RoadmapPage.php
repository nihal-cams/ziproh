<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RoadmapPage extends Model
{
    protected $fillable = [
        'page_key', 'hero_title', 'hero_image_path', 'hero_accessible_label',
        'intro_link_text', 'intro_link_url', 'intro_heading', 'intro_description',
        'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function stages(): HasMany
    {
        return $this->hasMany(RoadmapStage::class)->orderBy('display_order')->orderBy('id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
