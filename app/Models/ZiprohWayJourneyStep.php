<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZiprohWayJourneyStep extends Model
{
    protected $fillable = ['ziproh_way_page_id', 'phase_label', 'title', 'description', 'display_order', 'is_enabled'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(ZiprohWayPage::class, 'ziproh_way_page_id');
    }
}
