<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HomePage extends Model
{
    protected $fillable = [
        'page_key',
        'about_eyebrow',
        'about_heading',
        'about_paragraph_1',
        'about_paragraph_2',
        'about_image_path',
        'about_image_alt',
        'about_button_text',
        'about_button_url',
        'provider_heading',
        'provider_description',
        'clarity_heading',
        'clarity_background_image_path',
        'clarity_background_accessible_label',
        'support_heading',
        'support_description',
        'support_image_path',
        'support_image_alt',
        'offer_eyebrow',
        'offer_eyebrow_url',
        'offer_heading',
        'offer_description',
        'way_heading',
        'way_description',
        'way_image_path',
        'way_image_alt',
        'way_button_text',
        'way_button_url',
        'experience_eyebrow',
        'experience_heading',
        'experience_description',
        'experience_button_text',
        'experience_button_url',
        'testimonials_eyebrow',
        'testimonials_heading',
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

    public function heroSlides(): HasMany
    {
        return $this->hasMany(HomeHeroSlide::class)->orderBy('display_order')->orderBy('id');
    }

    public function providerCards(): HasMany
    {
        return $this->hasMany(HomeProviderCard::class)->orderBy('display_order')->orderBy('id');
    }

    public function clarityItems(): HasMany
    {
        return $this->hasMany(HomeClarityItem::class)->orderBy('display_order')->orderBy('id');
    }

    public function supportItems(): HasMany
    {
        return $this->hasMany(HomeSupportItem::class)->orderBy('display_order')->orderBy('id');
    }

    public function offerCards(): HasMany
    {
        return $this->hasMany(HomeOfferCard::class)->orderBy('display_order')->orderBy('id');
    }

    public function caseStudies(): HasMany
    {
        return $this->hasMany(HomeCaseStudy::class)->orderBy('display_order')->orderBy('id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(PageSeo::class, 'page_key', 'page_key');
    }
}
