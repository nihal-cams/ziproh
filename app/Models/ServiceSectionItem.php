<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceSectionItem extends Model
{
    protected $fillable = [
        'service_section_id',
        'text',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(ServiceSection::class, 'service_section_id');
    }
}
