<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoadmapItem extends Model
{
    protected $fillable = ['roadmap_stage_id', 'lead_text', 'description', 'display_order', 'is_enabled'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(RoadmapStage::class, 'roadmap_stage_id');
    }
}
