<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactCareerSection extends Model
{
    protected $fillable = ['label', 'is_enabled'];

    protected $casts = ['is_enabled' => 'boolean'];
}
