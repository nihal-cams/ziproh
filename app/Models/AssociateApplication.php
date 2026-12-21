<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociateApplication extends Model
{
    protected $table = 'associate_applications';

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
        'coverage',
        'background',
        'experience',
        'registration',
        'regulated_experience',
        'specialisms',
        'mock_experience',
        'dbs',
        'right_to_work',
        'insurance',
        'availability',
        'expertise',
        'linkedin',
        'conflict',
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
