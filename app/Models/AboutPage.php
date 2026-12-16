<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AboutPage extends Model
{
    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_image_path',
        'hero_accessible_label',
        'testimonials_heading',
        'intro_heading',
        'intro_paragraph_1',
        'intro_paragraph_2',
        'founder_heading',
        'founder_paragraph_1',
        'founder_paragraph_2',
        'founder_paragraph_3',
        'founder_paragraph_4',
        'founder_statement',
        'founder_name',
        'founder_role',
        'promise_heading',
        'promise_subheading',
        'promise_description',
        'drives_heading',
        'vision_label',
        'vision_heading',
        'vision_description',
        'vision_image_path',
        'vision_image_alt',
        'mission_label',
        'mission_heading',
        'mission_description',
        'mission_image_path',
        'mission_image_alt',
        'values_heading',
        'bring_heading',
        'bring_image_path',
        'bring_image_alt',
        'experience_heading',
        'experience_paragraph_1',
        'experience_paragraph_2',
        'working_heading',
        'accreditations_heading',
        'social_heading',
        'social_subheading',
        'social_description',
        'social_image_path',
        'social_image_alt',
        'social_button_text',
        'social_button_url',
        'social_closing_statement',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function values(): HasMany
    {
        return $this->hasMany(AboutValue::class)->orderBy('display_order')->orderBy('id');
    }

    public function bringItems(): HasMany
    {
        return $this->hasMany(AboutBringItem::class)->orderBy('display_order')->orderBy('id');
    }

    public function workingPrinciples(): HasMany
    {
        return $this->hasMany(AboutWorkingPrinciple::class)->orderBy('display_order')->orderBy('id');
    }

    public function accreditations(): HasMany
    {
        return $this->hasMany(AboutAccreditation::class)->orderBy('display_order')->orderBy('id');
    }

    public function socialInitiatives(): HasMany
    {
        return $this->hasMany(AboutSocialInitiative::class)->orderBy('display_order')->orderBy('id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
