<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferCard extends Model
{
    protected $fillable = [
        'offer_page_id',
        'card_key',
        'title',
        'tagline',
        'description',
        'button_text',
        'button_url',
        'display_order',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(OfferPage::class, 'offer_page_id');
    }
}
