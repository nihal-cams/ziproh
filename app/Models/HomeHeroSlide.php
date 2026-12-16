<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeHeroSlide extends Model
{
    protected $fillable = [
        'home_page_id',
        'heading',
        'description',
        'image_path',
        'image_alt',
        'primary_button_text',
        'primary_button_url',
        'secondary_button_text',
        'secondary_button_url',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'display_order' => 'integer'];
    }

    public function homePage(): BelongsTo
    {
        return $this->belongsTo(HomePage::class);
    }
}
