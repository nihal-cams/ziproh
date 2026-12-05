<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoadmapStage extends Model
{
    protected $fillable = ['roadmap_page_id', 'stage_key', 'title', 'timeframe', 'display_order'];

    public function page(): BelongsTo
    {
        return $this->belongsTo(RoadmapPage::class, 'roadmap_page_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RoadmapItem::class)->orderBy('display_order')->orderBy('id');
    }
}
