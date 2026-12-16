<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeOfferCard extends Model
{
    protected $fillable = [
        'home_page_id',
        'title',
        'description',
        'image_path',
        'image_alt',
        'button_text',
        'button_url',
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
