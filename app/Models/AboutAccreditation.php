<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AboutAccreditation extends Model
{
    protected $fillable = [
        'about_page_id',
        'name',
        'image_path',
        'image_alt',
        'image_width',
        'image_height',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'display_order' => 'integer'];
    }

    public function aboutPage(): BelongsTo
    {
        return $this->belongsTo(AboutPage::class);
    }
}
