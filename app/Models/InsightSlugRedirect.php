<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsightSlugRedirect extends Model
{
    protected $fillable = [
        'insight_article_id',
        'slug',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(InsightArticle::class, 'insight_article_id');
    }
}
