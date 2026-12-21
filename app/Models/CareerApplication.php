<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $table = 'career_applications';

    protected $casts = [
        'created_at' => 'immutable_datetime',
        'updated_at' => 'immutable_datetime',
        'accepted_at' => 'immutable_datetime',
        'notification_attempted_at' => 'immutable_datetime',
        'notification_sent_at' => 'immutable_datetime',
    ];

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'town',
        'area',
        'employer',
        'right_to_work',
        'registration',
        'motivation',
        'linkedin',
        'consent',
        'reference',
        'submission_key',
        'consent_wording',
        'accepted_at',
        'notification_status',
        'notification_attempted_at',
        'notification_sent_at',
        'notification_failure',
    ];
}
