<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LegalPage extends Model
{
    public const PAGES = [
        'privacy-policy' => 'Privacy Policy',
        'terms-and-conditions' => 'Terms & Conditions',
        'accessibility' => 'Accessibility',
    ];

    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_image_path',
        'hero_accessible_label',
        'last_updated_on',
        'body',
        'cta_heading',
        'cta_description',
        'cta_button_text',
        'cta_button_url',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['last_updated_on' => 'immutable_date', 'is_published' => 'boolean'];
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
