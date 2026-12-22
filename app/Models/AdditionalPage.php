<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AdditionalPage extends Model
{
    protected $fillable = [
        'name', 'slug', 'hero_title', 'hero_image_path', 'hero_accessible_label',
        'body', 'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url',
        'display_order', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'display_order' => 'integer'];
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
