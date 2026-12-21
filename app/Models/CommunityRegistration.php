<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunityRegistration extends Model
{
    protected $table = 'community_registrations';

    protected $casts = [
        'created_at' => 'immutable_datetime',
        'updated_at' => 'immutable_datetime',
        'accepted_at' => 'immutable_datetime',
        'notification_attempted_at' => 'immutable_datetime',
        'notification_sent_at' => 'immutable_datetime',
    ];

    protected $fillable = [
        'name',
        'email',
        'organisation',
        'role',
        'org_type',
        'interest',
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
