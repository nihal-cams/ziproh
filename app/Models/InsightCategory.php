<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InsightCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(InsightArticle::class);
    }
}
