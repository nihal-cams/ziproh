<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OfferPage extends Model
{
    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_image_path',
        'hero_accessible_label',
        'intro_heading',
        'intro_paragraph_1',
        'intro_paragraph_2',
        'hub_title',
        'hub_description',
        'connection_heading',
        'connection_paragraph',
        'logic_heading',
        'logic_paragraph',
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

    public function cards(): HasMany
    {
        return $this->hasMany(OfferCard::class)->orderBy('display_order')->orderBy('id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
