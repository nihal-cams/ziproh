<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactCareerItem extends Model
{
    protected $table = 'contact_career_items';

    protected $fillable = [
        'title',
        'description',
        'button_url',
        'button_text',
        'display_order',
        'is_enabled',
    ];
}
