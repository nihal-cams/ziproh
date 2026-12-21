<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactPageDetail extends Model
{
    protected $table = 'contact_page_details';

    protected $fillable = [
        'address',
        'email',
        'phone',
        'vat_number',
    ];
}
