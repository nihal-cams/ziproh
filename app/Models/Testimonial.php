<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'quote',
        'person_name',
        'person_role',
        'organisation_name',
        'image_path',
        'image_alt',
        'display_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'display_order' => 'integer'];
    }
}
