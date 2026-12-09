<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyCourse extends Model
{
    protected $fillable = [
        'service_page_id',
        'title',
        'tagline',
        'thumbnail_path',
        'thumbnail_alt',
        'pdf_path',
        'button_text',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(ServicePage::class, 'service_page_id');
    }
}
